<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Strategies\StandardPriority;
use App\Strategies\VipPriority;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = $user->role === 'admin'
            ? Ticket::with(['user', 'assignee'])
            : $user->tickets()->with('assignee');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        $tickets = $query->latest()->paginate(10)->withQueryString();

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
            'category' => 'required|string|in:Network & Wi-Fi,Lab Hardware,Software & OS,Projector & AV,Account & Email',
            'location' => 'required|string|max:255',
            'priority' => 'required|string|in:Low,Medium,High,Critical',
            'description' => 'required|string',
        ]);

        $request->user()->tickets()->create([
            ...$validated,
            'status' => 'Open',
        ]);

        return redirect()->route('tickets.index')->with('success', 'Ticket created successfully.');
    }

    public function show(Request $request, Ticket $ticket)
    {
        if ($request->user()->role !== 'admin' && $request->user()->id !== $ticket->user_id) {
            abort(403, 'Unauthorized access to this ticket.');
        }

        $ticket->load([
            'user',
            'assignee',
            'comments.user',
            'activityLogs' => fn($q) => $q->with('user')->latest(),
        ]);

        $strategy = in_array($ticket->user->role, ['admin', 'faculty'], true)
            ? new VipPriority()
            : new StandardPriority();

        $sla = $strategy->calculateSLA($ticket);

        return view('tickets.show', compact('ticket', 'sla'));
    }

    public function updateStatus(Request $request, Ticket $ticket)
    {
        if ($request->user()->role !== 'admin') {
            abort(403, 'Only administrators can update ticket status.');
        }

        $validated = $request->validate([
            'status' => 'required|in:Open,In Progress,Resolved',
        ]);

        $ticket->update([
            'status' => $validated['status'],
            'assigned_to' => $request->user()->id,
        ]);

        return back()->with('success', 'Ticket status updated successfully.');
    }

    public function storeComment(Request $request, Ticket $ticket)
    {
        if ($request->user()->role !== 'admin' && $request->user()->id !== $ticket->user_id) {
            abort(403, 'Unauthorized access.');
        }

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
