<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-900 leading-tight">
                    Campus IT Incident Tickets
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    @if(Auth::user()->role === 'admin')
                        Viewing all campus incidents across engineering buildings and residential halls.
                    @else
                        Viewing incidents submitted by your account.
                    @endif
                </p>
            </div>
            <a href="{{ route('tickets.create') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg text-sm transition shadow-md shadow-indigo-600/20 flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>+ Report New Issue</span>
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Flash Banner -->
            @if(session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <!-- Search & Filter Bar -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                <form method="GET" action="{{ route('tickets.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-center">
                    <!-- Search Input -->
                    <div class="lg:col-span-5">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by title or location (e.g. Lab 302)..." class="w-full pl-9 pr-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                    </div>

                    <!-- Category Select -->
                    <div class="lg:col-span-3">
                        <select name="category" class="w-full py-2 border border-gray-300 rounded-lg text-sm text-gray-700 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">All Categories</option>
                            @foreach(['Network & Wi-Fi', 'Lab Hardware', 'Software & OS', 'Projector & AV', 'Account & Email'] as $cat)
                                <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status Select -->
                    <div class="lg:col-span-2">
                        <select name="status" class="w-full py-2 border border-gray-300 rounded-lg text-sm text-gray-700 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">All Statuses</option>
                            <option value="Open" @selected(request('status') === 'Open')>Open</option>
                            <option value="In Progress" @selected(request('status') === 'In Progress')>In Progress</option>
                            <option value="Resolved" @selected(request('status') === 'Resolved')>Resolved</option>
                        </select>
                    </div>

                    <!-- Actions -->
                    <div class="lg:col-span-2 flex items-center gap-2">
                        <button type="submit" class="w-full py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold transition shadow-sm">
                            Filter
                        </button>
                        @if(request()->hasAny(['search', 'category', 'status']))
                            <a href="{{ route('tickets.index') }}" class="px-3 py-2 border border-gray-300 hover:bg-gray-50 text-gray-600 rounded-lg text-sm font-medium transition" title="Clear filters">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Tickets Table -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-600">
                        <thead class="bg-gray-50 text-xs uppercase font-semibold text-gray-500 border-b border-gray-100">
                            <tr>
                                <th class="px-6 py-3.5">#ID & Incident Title</th>
                                <th class="px-4 py-3.5">Category</th>
                                <th class="px-4 py-3.5">Location</th>
                                <th class="px-4 py-3.5">Priority</th>
                                <th class="px-4 py-3.5">Status</th>
                                @if(Auth::user()->role === 'admin')
                                    <th class="px-4 py-3.5">Reporter</th>
                                @endif
                                <th class="px-4 py-3.5">Assigned To</th>
                                <th class="px-6 py-3.5 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($tickets as $ticket)
                                <tr class="hover:bg-gray-50/80 transition">
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-gray-900">
                                            <a href="{{ route('tickets.show', $ticket) }}" class="hover:text-indigo-600">
                                                #{{ $ticket->id }} {{ $ticket->title }}
                                            </a>
                                        </div>
                                        <div class="text-xs text-gray-400 mt-0.5">
                                            Submitted {{ $ticket->created_at->diffForHumans() }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <span class="text-xs font-medium text-gray-700 bg-gray-100 px-2.5 py-1 rounded-md">
                                            {{ $ticket->category }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-gray-700 text-xs font-medium">
                                        {{ $ticket->location }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        @if($ticket->priority === 'Critical')
                                            <span class="px-2.5 py-1 text-xs font-bold rounded-md bg-red-100 text-red-700 border border-red-200">Critical</span>
                                        @elseif($ticket->priority === 'High')
                                            <span class="px-2.5 py-1 text-xs font-bold rounded-md bg-orange-100 text-orange-700 border border-orange-200">High</span>
                                        @elseif($ticket->priority === 'Medium')
                                            <span class="px-2.5 py-1 text-xs font-bold rounded-md bg-amber-100 text-amber-700 border border-amber-200">Medium</span>
                                        @else
                                            <span class="px-2.5 py-1 text-xs font-bold rounded-md bg-slate-100 text-slate-700 border border-slate-200">Low</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        @if($ticket->status === 'Resolved')
                                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-800">Resolved</span>
                                        @elseif($ticket->status === 'In Progress')
                                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-sky-100 text-sky-800">In Progress</span>
                                        @else
                                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-800">Open</span>
                                        @endif
                                    </td>
                                    @if(Auth::user()->role === 'admin')
                                        <td class="px-4 py-4 whitespace-nowrap text-xs">
                                            <div class="font-medium text-gray-900">{{ $ticket->user->name }}</div>
                                            <div class="text-gray-400 font-mono text-[11px]">{{ $ticket->user->role }}</div>
                                        </td>
                                    @endif
                                    <td class="px-4 py-4 whitespace-nowrap text-xs">
                                        @if($ticket->assignee)
                                            <span class="font-medium text-indigo-700">{{ $ticket->assignee->name }}</span>
                                        @else
                                            <span class="text-gray-400 italic">Unassigned</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <a href="{{ route('tickets.show', $ticket) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-semibold text-xs transition">
                                            Inspect &rarr;
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center">
                                        <div class="max-w-sm mx-auto">
                                            <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                            </svg>
                                            <p class="font-semibold text-gray-700 text-base">No tickets found</p>
                                            <p class="text-xs text-gray-400 mt-1">Try adjusting your search criteria or report a new campus issue.</p>
                                            <a href="{{ route('tickets.create') }}" class="mt-4 inline-block px-4 py-2 bg-indigo-600 text-white text-xs font-semibold rounded-lg hover:bg-indigo-700 transition">
                                                + Report Incident
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($tickets->hasPages())
                    <div class="p-4 border-t border-gray-100">
                        {{ $tickets->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
