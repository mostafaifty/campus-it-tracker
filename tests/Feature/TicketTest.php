<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_student_can_create_ticket_and_triggers_observer_activity_log(): void
    {
        $student = User::factory()->create(['role' => 'student']);

        $response = $this->actingAs($student)->post('/tickets', [
            'title' => 'Lab 3 WiFi Disconnected',
            'category' => 'Network & Wi-Fi',
            'location' => 'CSE Building - Lab 302',
            'priority' => 'High',
            'description' => 'Router drops packets every 5 minutes during lab session.',
        ]);

        $response->assertRedirect('/tickets');

        $this->assertDatabaseHas('tickets', [
            'title' => 'Lab 3 WiFi Disconnected',
            'category' => 'Network & Wi-Fi',
            'location' => 'CSE Building - Lab 302',
            'priority' => 'High',
            'user_id' => $student->id,
            'status' => 'Open',
        ]);

        $ticket = Ticket::where('title', 'Lab 3 WiFi Disconnected')->first();
        $this->assertNotNull($ticket);

        $this->assertDatabaseHas('activity_logs', [
            'ticket_id' => $ticket->id,
            'action' => 'Ticket Submitted',
        ]);
    }

    public function test_rbac_enforcement_student_forbidden_to_update_status_admin_succeeds(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $admin = User::factory()->create(['role' => 'admin']);
        $ticket = Ticket::factory()->create(['user_id' => $student->id, 'status' => 'Open']);

        // Student attempt must result in 403 Forbidden
        $this->actingAs($student)
            ->patch("/tickets/{$ticket->id}/status", ['status' => 'In Progress'])
            ->assertForbidden();

        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'status' => 'Open',
        ]);

        // Admin attempt succeeds and assigns ticket to the admin
        $this->actingAs($admin)
            ->patch("/tickets/{$ticket->id}/status", ['status' => 'In Progress'])
            ->assertRedirect();

        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'status' => 'In Progress',
            'assigned_to' => $admin->id,
        ]);
    }

    public function test_strategy_pattern_renders_vip_sla_for_admin_and_standard_sla_for_student(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'student']);

        $vipTicket = Ticket::factory()->create([
            'user_id' => $admin->id,
            'priority' => 'Critical',
        ]);

        $standardTicket = Ticket::factory()->create([
            'user_id' => $student->id,
            'priority' => 'Critical',
        ]);

        // Admin ticket viewed displays VIP SLA (4 Hours Fast-Track)
        $this->actingAs($admin)->get("/tickets/{$vipTicket->id}")
            ->assertOk()
            ->assertSee('VIP')
            ->assertSee('4 Hours (VIP Fast-Track)');

        // Student ticket viewed displays Standard SLA (24 Hours Standard High)
        $this->actingAs($student)->get("/tickets/{$standardTicket->id}")
            ->assertOk()
            ->assertSee('Standard')
            ->assertSee('24 Hours (Standard High)');
    }

    public function test_observer_and_mocked_notification_service_on_status_change(): void
    {
        $mock = $this->mock(NotificationService::class);
        $mock->shouldReceive('sendStatusUpdate')->once();

        $admin = User::factory()->create(['role' => 'admin']);
        $ticket = Ticket::factory()->create(['status' => 'Open']);

        $this->actingAs($admin)->patch("/tickets/{$ticket->id}/status", [
            'status' => 'Resolved',
        ])->assertRedirect();

        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'status' => 'Resolved',
            'assigned_to' => $admin->id,
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'ticket_id' => $ticket->id,
            'action' => 'Status Updated',
            'details' => 'Status changed to Resolved',
        ]);
    }

    public function test_user_can_comment_on_ticket(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'student']);
        $ticket = Ticket::factory()->create(['user_id' => $student->id]);

        $this->actingAs($student)->post("/tickets/{$ticket->id}/comments", [
            'body' => 'Investigating switch port 12.',
        ])->assertRedirect();

        $this->assertDatabaseHas('comments', [
            'ticket_id' => $ticket->id,
            'user_id' => $student->id,
            'body' => 'Investigating switch port 12.',
        ]);
    }
}
