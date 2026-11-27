<?php

namespace Database\Factories;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ticket>
 */
class TicketFactory extends Factory
{
    protected $model = Ticket::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'assigned_to' => null,
            'title' => fake()->sentence(4),
            'category' => fake()->randomElement([
                'Network & Wi-Fi',
                'Lab Hardware',
                'Software & OS',
                'Projector & AV',
                'Account & Email',
            ]),
            'location' => fake()->randomElement([
                'CSE Building - Lab 302',
                'Central Library - 2nd Floor',
                'Shahid Shahidul Islam Hall',
                'Admin Building - Room 104',
                'Auditorium - AV Control',
            ]),
            'priority' => fake()->randomElement(['Low', 'Medium', 'High', 'Critical']),
            'description' => fake()->paragraph(),
            'status' => 'Open',
        ];
    }
}
