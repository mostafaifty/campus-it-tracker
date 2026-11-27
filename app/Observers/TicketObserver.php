<?php

namespace App\Observers;

use App\Models\ActivityLog;
use App\Models\Ticket;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;

class TicketObserver
{
    public function __construct(protected NotificationService $notifier) {}

    public function created(Ticket $ticket): void
    {
        ActivityLog::create([
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id() ?? $ticket->user_id,
            'action' => 'Ticket Submitted',
            'details' => "Ticket created under {$ticket->category} ({$ticket->priority} priority)",
        ]);
    }

    public function updated(Ticket $ticket): void
    {
        if ($ticket->wasChanged('status')) {
            ActivityLog::create([
                'ticket_id' => $ticket->id,
                'user_id' => Auth::id() ?? $ticket->user_id,
                'action' => 'Status Updated',
                'details' => "Status changed to {$ticket->status}",
            ]);

            $this->notifier->sendStatusUpdate($ticket);
        }
    }
}
