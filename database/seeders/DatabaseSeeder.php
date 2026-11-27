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
     * Seed the application's database with realistic RUET campus IT data.
     */
    public function run(): void
    {
        // 1. Seed 3 Users (all with password: 'password')
        $admin = User::firstOrCreate(
            ['email' => 'admin@ruet.ac.bd'],
            [
                'name' => 'IT Support Admin',
                'role' => 'admin',
                'password' => Hash::make('password'),
            ]
        );

        $ifty = User::firstOrCreate(
            ['email' => 'ifty@ruet.ac.bd'],
            [
                'name' => 'Mostafa Maruf Ifty',
                'role' => 'student',
                'password' => Hash::make('password'),
            ]
        );

        $student = User::firstOrCreate(
            ['email' => 'student@ruet.ac.bd'],
            [
                'name' => 'Tanvir Ahmed',
                'role' => 'student',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Seed 8 Realistic RUET Campus IT Tickets
        $tickets = [
            [
                'user_id' => $ifty->id,
                'assigned_to' => null,
                'title' => 'Primary Gateway Core Switch Packet Dropping in CSE Lab 302',
                'category' => 'Network & Wi-Fi',
                'location' => 'CSE Building - Lab 302',
                'priority' => 'Critical',
                'description' => "During competitive programming lab sessions, Cisco 2960 core switch in Lab 302 drops ICMP and TCP packets every 2 minutes. All 45 student workstations lose default gateway connection simultaneously.",
                'status' => 'Open',
            ],
            [
                'user_id' => $student->id,
                'assigned_to' => $admin->id,
                'title' => 'Workstation #14 SMPS Power Unit Failure with Electrical Odor',
                'category' => 'Lab Hardware',
                'location' => 'Central Library - 2nd Floor',
                'priority' => 'High',
                'description' => "Workstation #14 suddenly shut down during thesis journal searching. The power supply unit emits a burning smell and trips the local surge protector.",
                'status' => 'In Progress',
                'comment' => [
                    'user_id' => $admin->id,
                    'body' => 'Hardware technician dispatched with replacement 450W PSU and cable tester. Station cordoned off.',
                ],
            ],
            [
                'user_id' => $ifty->id,
                'assigned_to' => $admin->id,
                'title' => 'Ubuntu Linux Dual Boot GRUB Bootloader Corrupted on PC 08',
                'category' => 'Software & OS',
                'location' => 'CSE Building - Lab 301',
                'priority' => 'Medium',
                'description' => "PC 08 in Software Engineering Lab fails to boot into Ubuntu 24.04 LTS after a background Windows 11 update overwrote the EFI partition entries.",
                'status' => 'Resolved',
                'comment' => [
                    'user_id' => $admin->id,
                    'body' => 'Restored GRUB bootloader via live USB chroot and verified dual boot partition table with student.',
                ],
            ],
            [
                'user_id' => $admin->id,
                'assigned_to' => $admin->id,
                'title' => 'High-Lumen Epson Overhead Projector HDMI Transmitter Lost Sync',
                'category' => 'Projector & AV',
                'location' => 'Auditorium - Main Stage',
                'priority' => 'Critical',
                'description' => "Main auditorium overhead projector has flickering horizontal lines and disconnects when switching laptop inputs on the podium ahead of tomorrow's technical seminar.",
                'status' => 'In Progress',
                'comment' => [
                    'user_id' => $ifty->id,
                    'body' => 'Tested with multiple laptops; VGA port syncs properly but HDMI 1 & 2 fail EDID handshake.',
                ],
            ],
            [
                'user_id' => $student->id,
                'assigned_to' => null,
                'title' => 'RUET Institutional G-Suite Email Storage Quota Sync Failure',
                'category' => 'Account & Email',
                'location' => 'Admin Building - Room 104',
                'priority' => 'Low',
                'description' => "Student institutional account reflects outdated 15GB drive limitation instead of academic quota, preventing upload of large research datasets for project archive.",
                'status' => 'Open',
            ],
            [
                'user_id' => $ifty->id,
                'assigned_to' => null,
                'title' => 'Ubiquiti UniFi AP Outdoor Access Point Reboot Loop on 3rd Floor',
                'category' => 'Network & Wi-Fi',
                'location' => 'Shahid Shahidul Islam Hall - Block B',
                'priority' => 'High',
                'description' => "Hall Wi-Fi access point restarts whenever more than 30 devices associate during evening peak study hours. Potential PoE cable degradation suspected.",
                'status' => 'Open',
            ],
            [
                'user_id' => $student->id,
                'assigned_to' => $admin->id,
                'title' => 'Logic Analyzer USB Interface Driver Signature Enforcement Block',
                'category' => 'Lab Hardware',
                'location' => 'CSE Building - Lab 304',
                'priority' => 'Medium',
                'description' => "Digital Logic analyzer is not recognized on Lab Terminal 04 due to Windows 11 driver signature policy blocking legacy USB analyzer controllers.",
                'status' => 'Resolved',
                'comment' => [
                    'user_id' => $admin->id,
                    'body' => 'Deployed WHQL-signed firmware driver package and verified real-time signal capture in Sigrok PulseView.',
                ],
            ],
            [
                'user_id' => $ifty->id,
                'assigned_to' => $admin->id,
                'title' => 'CUDA Toolkit and PyTorch Driver Mismatch on Deep Learning Rig',
                'category' => 'Software & OS',
                'location' => 'CSE Building - Lab 302',
                'priority' => 'Critical',
                'description' => "NVIDIA RTX 4090 workstation GPU driver updated to 550.xx breaking PyTorch CUDA 12.1 runtime bindings for thesis research models.",
                'status' => 'In Progress',
                'comment' => [
                    'user_id' => $admin->id,
                    'body' => 'Rolling back driver to production NVIDIA 535 LTS branch to maintain CUDA 12.1 parity.',
                ],
            ],
        ];

        foreach ($tickets as $data) {
            $commentData = $data['comment'] ?? null;
            unset($data['comment']);

            $ticket = Ticket::create($data);

            if ($commentData) {
                Comment::create([
                    'ticket_id' => $ticket->id,
                    'user_id' => $commentData['user_id'],
                    'body' => $commentData['body'],
                ]);
            }
        }
    }
}
