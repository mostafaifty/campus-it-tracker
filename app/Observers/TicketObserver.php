<?php

namespace App\Observers;

use App\Models\Ticket;
use App\Services\NotificationService;

class TicketObserver
{
    public function __construct(protected NotificationService $notifier) {}

    public function updated(Ticket $ticket): void
    {
        if ($ticket->wasChanged('status') && $ticket->status === 'Resolved') {
            $this->notifier->sendStatusUpdate($ticket);
        }
    }
}
