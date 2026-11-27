<?php

namespace App\Strategies;

use App\Models\Ticket;

class VipPriority implements PriorityStrategy
{
    public function calculateSLA(Ticket $ticket): array
    {
        if ($ticket->priority === 'Critical') {
            return [
                'hours' => 4,
                'label' => '4 Hours (VIP Fast-Track)',
                'tier' => 'VIP',
            ];
        }

        return [
            'hours' => 12,
            'label' => '12 Hours (VIP Priority)',
            'tier' => 'VIP',
        ];
    }
}
