<?php

namespace App\Strategies;

use App\Models\Ticket;

interface PriorityStrategy
{
    /**
     * Calculate SLA resolution target for the given ticket.
     *
     * @param Ticket $ticket
     * @return array{hours: int, label: string, tier: string}
     */
    public function calculateSLA(Ticket $ticket): array;
}
