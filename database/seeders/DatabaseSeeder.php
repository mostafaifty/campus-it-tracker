<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@ruet.ac.bd'],
            [
                'name' => 'IT Admin',
                'role' => 'admin',
                'password' => Hash::make('password'),
            ]
        );

        $student = User::firstOrCreate(
            ['email' => 'student@ruet.ac.bd'],
            [
                'name' => 'Student User',
                'role' => 'student',
                'password' => Hash::make('password'),
            ]
        );

        $ticket1 = Ticket::create([
            'user_id' => $student->id,
            'title' => 'Lab 3 WiFi Gateway Unreachable',
            'description' => 'Students in CSE Lab 3 cannot connect to the primary lab router. Packet loss is near 100%.',
            'status' => 'Open',
        ]);

        $ticket2 = Ticket::create([
            'user_id' => $student->id,
            'title' => 'Library Workstation OS Update Stalled',
            'description' => 'Workstation #12 in the central library is frozen during system package updates.',
            'status' => 'In Progress',
        ]);

        $ticket3 = Ticket::create([
            'user_id' => $student->id,
            'title' => 'Server Room Fiber Patch Cord Replaced',
            'description' => 'Core switch link between ECE building and Central Data Center restored with new patch cord.',
            'status' => 'Resolved',
        ]);

        Comment::create([
            'ticket_id' => $ticket2->id,
            'user_id' => $admin->id,
            'body' => 'Technician dispatched to the central library. Force-rebooting into recovery console to complete package installations.',
        ]);
    }
}

