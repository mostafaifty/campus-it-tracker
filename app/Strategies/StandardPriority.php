<?php

namespace App\Strategies;

use App\Models\Ticket;

class StandardPriority implements PriorityStrategy
{
    public function calculateSLA(Ticket $ticket): array
    {
        if ($ticket->priority === 'Critical') {
            return [
                'hours' => 24,
                'label' => '24 Hours (Standard High)',
                'tier' => 'Standard',
            ];
        }

        if (in_array($ticket->priority, ['High', 'Medium'], true)) {
            return [
                'hours' => 48,
                'label' => '48 Hours (Standard)',
                'tier' => 'Standard',
            ];
        }

        return [
            'hours' => 72,
            'label' => '72 Hours (Standard Low)',
            'tier' => 'Standard',
        ];
    }
}
