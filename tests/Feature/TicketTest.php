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

    public function test_authenticated_user_can_create_ticket(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/tickets', [
            'title' => 'Lab 3 WiFi Disconnected',
            'description' => 'Router drops packets every 5 minutes.',
        ]);

        $response->assertRedirect('/tickets');
        $this->assertDatabaseHas('tickets', [
            'title' => 'Lab 3 WiFi Disconnected',
            'user_id' => $user->id,
            'status' => 'Open',
        ]);
    }

    public function test_user_can_comment_and_vip_strategy_applies_to_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $ticket = Ticket::factory()->create(['user_id' => $admin->id]);

        $this->actingAs($admin)->post("/tickets/{$ticket->id}/comments", [
            'body' => 'Investigating switch port.',
        ])->assertRedirect();

        $this->assertDatabaseHas('comments', [
            'ticket_id' => $ticket->id,
            'body' => 'Investigating switch port.',
        ]);

        $this->actingAs($admin)->get("/tickets/{$ticket->id}")
            ->assertOk()
            ->assertSee('12 hours');
    }

    public function test_resolving_ticket_triggers_mocked_notification_service(): void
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
        ]);
    }
}
