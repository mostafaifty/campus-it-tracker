<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Strategies\StandardPriority;
use App\Strategies\VipPriority;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with('user')->latest()->get();
        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('tickets.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $request->user()->tickets()->create($validated);

        return redirect()->route('tickets.index')->with('success', 'Ticket created.');
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['user', 'comments.user']);
        $strategy = $ticket->user->role === 'admin' ? new VipPriority() : new StandardPriority();
        $sla = $strategy->calculateSLA();

        return view('tickets.show', compact('ticket', 'sla'));
    }

    public function updateStatus(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'status' => 'required|in:Open,In Progress,Resolved',
        ]);

        $ticket->update(['status' => $validated['status']]);

        return back()->with('success', 'Status updated.');
    }

    public function storeComment(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'body' => 'required|string',
        ]);

        $ticket->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        return back()->with('success', 'Comment added.');
    }
}
