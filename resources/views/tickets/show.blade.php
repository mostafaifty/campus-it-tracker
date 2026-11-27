<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-xs font-mono font-bold text-gray-500">Ticket #{{ $ticket->id }}</span>
                    <span>&bull;</span>
                    <span class="text-xs font-medium text-gray-500">{{ $ticket->created_at->format('M d, Y h:i A') }}</span>
                </div>
                <h2 class="font-bold text-2xl text-gray-900 leading-tight">
                    {{ $ticket->title }}
                </h2>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('tickets.index') }}" class="px-4 py-2 border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 font-medium rounded-lg text-sm transition">
                    &larr; Back to Tickets
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Flash Banner -->
            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- Left 2 Cols: Issue Details, Strategy SLA Banner, Threaded Comments -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- Strategy SLA Target Banner -->
                    <div class="rounded-xl border p-5 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 {{ $sla['tier'] === 'VIP' ? 'bg-gradient-to-r from-purple-50 via-indigo-50 to-blue-50 border-indigo-200' : 'bg-slate-50 border-slate-200' }}">
                        <div class="flex items-center gap-3.5">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center font-extrabold text-sm {{ $sla['tier'] === 'VIP' ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/30' : 'bg-slate-700 text-white' }}">
                                {{ $sla['hours'] }}h
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="text-xs uppercase tracking-wider font-extrabold {{ $sla['tier'] === 'VIP' ? 'text-indigo-700' : 'text-slate-700' }}">
                                        {{ $sla['tier'] }} SLA Resolution Target
                                    </span>
                                    <span class="text-[11px] font-mono px-2 py-0.5 rounded bg-white/80 border text-gray-600">Strategy Pattern</span>
                                </div>
                                <p class="text-base font-bold text-gray-900 mt-0.5">{{ $sla['label'] }}</p>
                                <p class="text-xs text-gray-500 mt-0.5">Computed dynamically for reporter role ({{ $ticket->user->role }}) and urgency ({{ $ticket->priority }}).</p>
                            </div>
                        </div>
                    </div>

                    <!-- Issue Description Card -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <div class="flex items-center justify-between pb-4 border-b border-gray-100 mb-4">
                            <h3 class="font-bold text-gray-900 text-base">Incident Overview & Symptoms</h3>
                            <div class="flex items-center gap-2">
                                <span class="text-xs px-2.5 py-1 rounded-md bg-gray-100 font-medium text-gray-700">{{ $ticket->category }}</span>
                                @if($ticket->priority === 'Critical')
                                    <span class="px-2.5 py-1 text-xs font-bold rounded-md bg-red-100 text-red-700 border border-red-200">Critical</span>
                                @elseif($ticket->priority === 'High')
                                    <span class="px-2.5 py-1 text-xs font-bold rounded-md bg-orange-100 text-orange-700 border border-orange-200">High</span>
                                @elseif($ticket->priority === 'Medium')
                                    <span class="px-2.5 py-1 text-xs font-bold rounded-md bg-amber-100 text-amber-700 border border-amber-200">Medium</span>
                                @else
                                    <span class="px-2.5 py-1 text-xs font-bold rounded-md bg-slate-100 text-slate-700 border border-slate-200">Low</span>
                                @endif
                            </div>
                        </div>

                        <div class="text-gray-800 text-sm leading-relaxed whitespace-pre-line">
                            {{ $ticket->description }}
                        </div>
                    </div>

                    <!-- Threaded Comments Section -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <div class="flex items-center justify-between pb-4 border-b border-gray-100 mb-6">
                            <h3 class="font-bold text-gray-900 text-base flex items-center gap-2">
                                <span>Technician & User Notes</span>
                                <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-gray-100 text-gray-600">{{ $ticket->comments->count() }}</span>
                            </h3>
                            <span class="text-xs text-gray-400">Incident communication log</span>
                        </div>

                        <div class="space-y-4 mb-6">
                            @forelse($ticket->comments as $comment)
                                <div class="p-4 rounded-xl border border-gray-100 {{ $comment->user->role === 'admin' ? 'bg-indigo-50/50 border-indigo-100' : 'bg-gray-50' }}">
                                    <div class="flex items-center justify-between mb-2">
                                        <div class="flex items-center gap-2">
                                            <span class="font-bold text-sm text-gray-900">{{ $comment->user->name }}</span>
                                            @if($comment->user->role === 'admin')
                                                <span class="text-[10px] uppercase font-bold tracking-wider px-2 py-0.5 rounded bg-indigo-100 text-indigo-800 border border-indigo-200">
                                                    IT Technician / Admin
                                                </span>
                                            @else
                                                <span class="text-[10px] uppercase font-bold tracking-wider px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                    Reporter
                                                </span>
                                            @endif
                                        </div>
                                        <span class="text-xs text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-sm text-gray-700 leading-relaxed">{{ $comment->body }}</p>
                                </div>
                            @empty
                                <div class="text-center py-6 text-gray-400 text-sm">
                                    No remarks or updates posted yet.
                                </div>
                            @endforelse
                        </div>

                        <!-- Add Comment Form -->
                        <form method="POST" action="{{ route('tickets.comments', $ticket) }}" class="space-y-3">
                            @csrf
                            <label for="body" class="block font-semibold text-xs text-gray-700 uppercase tracking-wider">Post an Update / Response</label>
                            <textarea id="body" name="body" rows="3" placeholder="Provide investigation details, dispatch notes, or user verification..." class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-indigo-500 focus:border-indigo-500" required></textarea>
                            <div class="flex justify-end">
                                <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg text-xs transition shadow-sm">
                                    Post Comment
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Right 1 Col: Metadata, Admin RBAC Controls, Observer Audit Timeline -->
                <div class="space-y-6">

                    <!-- Admin Status Control Card (RBAC guarded) -->
                    @if(Auth::user()->role === 'admin')
                        <div class="bg-white rounded-xl shadow-sm border border-indigo-200 p-5 bg-gradient-to-br from-white to-indigo-50/30">
                            <div class="flex items-center justify-between pb-3 border-b border-indigo-100 mb-4">
                                <h3 class="font-bold text-gray-900 text-sm uppercase tracking-wider flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    <span>Admin Triage Control</span>
                                </h3>
                                <span class="text-[10px] font-bold text-indigo-700 bg-indigo-100 px-2 py-0.5 rounded">RBAC Admin</span>
                            </div>

                            <form method="POST" action="{{ route('tickets.status', $ticket) }}" class="space-y-3">
                                @csrf
                                @method('PATCH')

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Update Incident State</label>
                                    <select name="status" class="w-full border border-gray-300 rounded-lg p-2 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                                        <option value="Open" @selected($ticket->status === 'Open')>Open (Pending Review)</option>
                                        <option value="In Progress" @selected($ticket->status === 'In Progress')>In Progress (Dispatched)</option>
                                        <option value="Resolved" @selected($ticket->status === 'Resolved')>Resolved (Issue Fixed)</option>
                                    </select>
                                </div>

                                <p class="text-[11px] text-gray-500 leading-tight">
                                    Updating status assigns this incident to you and fires the <code class="text-indigo-600 font-mono">TicketObserver</code> audit logger & notification dispatch.
                                </p>

                                <button type="submit" class="w-full py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-lg text-xs transition shadow-sm">
                                    Update Status & Assign To Me
                                </button>
                            </form>
                        </div>
                    @endif

                    <!-- Incident Metadata Card -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 space-y-4">
                        <h3 class="font-bold text-gray-900 text-sm uppercase tracking-wider pb-3 border-b border-gray-100">
                            Ticket Details
                        </h3>

                        <div class="space-y-3 text-xs">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-500 font-medium">Status</span>
                                @if($ticket->status === 'Resolved')
                                    <span class="px-2.5 py-1 font-bold rounded-full bg-emerald-100 text-emerald-800">Resolved</span>
                                @elseif($ticket->status === 'In Progress')
                                    <span class="px-2.5 py-1 font-bold rounded-full bg-sky-100 text-sky-800">In Progress</span>
                                @else
                                    <span class="px-2.5 py-1 font-bold rounded-full bg-amber-100 text-amber-800">Open</span>
                                @endif
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-gray-500 font-medium">Reporter</span>
                                <span class="font-semibold text-gray-900">{{ $ticket->user->name }} ({{ $ticket->user->role }})</span>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-gray-500 font-medium">Reporter Email</span>
                                <span class="font-mono text-gray-700">{{ $ticket->user->email }}</span>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-gray-500 font-medium">Campus Location</span>
                                <span class="font-semibold text-gray-900 text-right">{{ $ticket->location }}</span>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-gray-500 font-medium">Category</span>
                                <span class="font-semibold text-gray-900">{{ $ticket->category }}</span>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-gray-500 font-medium">Assigned Engineer</span>
                                @if($ticket->assignee)
                                    <span class="font-bold text-indigo-700">{{ $ticket->assignee->name }}</span>
                                @else
                                    <span class="text-gray-400 italic">Unassigned</span>
                                @endif
                            </div>

                            <div class="flex justify-between items-center pt-2 border-t border-gray-100">
                                <span class="text-gray-500 font-medium">Created</span>
                                <span class="text-gray-700">{{ $ticket->created_at->format('M d, Y h:i A') }}</span>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-gray-500 font-medium">Last Activity</span>
                                <span class="text-gray-700">{{ $ticket->updated_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Observer Audit & Notification Timeline -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                        <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-4">
                            <h3 class="font-bold text-gray-900 text-sm uppercase tracking-wider flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                </svg>
                                <span>Audit & Notification Trail</span>
                            </h3>
                            <span class="text-[10px] font-mono text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">Observer</span>
                        </div>

                        <div class="flow-root">
                            <ul class="-mb-6">
                                @forelse($ticket->activityLogs as $log)
                                    <li class="relative pb-5">
                                        @if(!$loop->last)
                                            <span class="absolute top-4 left-3 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                                        @endif
                                        <div class="relative flex items-start space-x-2.5">
                                            <div class="h-6 w-6 rounded-full bg-emerald-100 border border-emerald-300 flex items-center justify-center text-emerald-700 text-[10px] font-bold">
                                                &check;
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <div class="text-xs font-bold text-gray-900">
                                                    {{ $log->action }}
                                                </div>
                                                <p class="text-xs text-gray-600 mt-0.5">{{ $log->details }}</p>
                                                <p class="text-[11px] text-gray-400 mt-1">
                                                    By {{ $log->user?->name ?? 'System' }} &bull; {{ $log->created_at->diffForHumans() }}
                                                </p>
                                            </div>
                                        </div>
                                    </li>
                                @empty
                                    <li class="text-xs text-gray-400 py-3 text-center">No audit entries yet.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
