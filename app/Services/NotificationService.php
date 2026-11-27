<?php

namespace App\Services;

use App\Models\Ticket;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    public function sendStatusUpdate(Ticket $ticket): void
    {
        $email = $ticket->user?->email ?? 'student@ruet.ac.bd';
        Log::info("Notification sent to {$email}: Ticket #{$ticket->id} is now {$ticket->status}.");
    }
}
