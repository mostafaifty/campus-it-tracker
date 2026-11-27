<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-900 leading-tight flex items-center gap-2">
                    <span>Helpdesk Operations Dashboard</span>
                    @if(Auth::user()->role === 'admin')
                        <span class="text-xs px-2.5 py-0.5 rounded-full bg-indigo-100 text-indigo-700 font-semibold border border-indigo-200">System Administrator</span>
                    @else
                        <span class="text-xs px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700 font-semibold border border-emerald-200">Student Portal</span>
                    @endif
                </h2>
                <p class="text-sm text-gray-500 mt-1">Live campus infrastructure status, SLA resolution targets, and audit trail.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('tickets.index') }}" class="px-4 py-2 border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 font-medium rounded-lg text-sm transition shadow-sm">
                    View All Tickets
                </a>
                <a href="{{ route('tickets.create') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg text-sm transition shadow-md shadow-indigo-600/20 flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>+ Report New Issue</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- 4 KPI Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <!-- Total Tickets -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-indigo-600 p-5 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Tickets</p>
                        <p class="text-3xl font-extrabold text-gray-900 mt-1">{{ $totalTickets ?? 0 }}</p>
                        <p class="text-xs text-indigo-600 mt-1 font-medium">Recorded campus issues</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                </div>

                <!-- Open Issues -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-amber-500 p-5 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Open (Pending)</p>
                        <p class="text-3xl font-extrabold text-amber-600 mt-1">{{ $openTickets ?? 0 }}</p>
                        <p class="text-xs text-amber-600 mt-1 font-medium">Awaiting triage/assignment</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>

                <!-- In Progress -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-sky-500 p-5 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">In Progress</p>
                        <p class="text-3xl font-extrabold text-sky-600 mt-1">{{ $inProgressTickets ?? 0 }}</p>
                        <p class="text-xs text-sky-600 mt-1 font-medium">Technicians on site</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-sky-50 flex items-center justify-center text-sky-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                </div>

                <!-- Resolved -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-emerald-500 p-5 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Resolved</p>
                        <p class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $resolvedTickets ?? 0 }}</p>
                        <p class="text-xs text-emerald-600 mt-1 font-medium">Closed & confirmed fixed</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left 2 Cols: Category Breakdown & Recent Tickets -->
                <div class="lg:col-span-2 space-y-8">
                    <!-- Category Breakdown -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold text-gray-900 text-base">Category Incident Distribution</h3>
                            <span class="text-xs text-gray-400 font-medium">Campus-wide metrics</span>
                        </div>

                        <div class="space-y-4">
                            @php
                                $total = max($totalTickets, 1);
                                $categoryColors = [
                                    'Network & Wi-Fi' => 'bg-indigo-600',
                                    'Lab Hardware' => 'bg-emerald-600',
                                    'Software & OS' => 'bg-sky-600',
                                    'Projector & AV' => 'bg-amber-600',
                                    'Account & Email' => 'bg-purple-600',
                                ];
                            @endphp

                            @foreach($categoryStats as $category => $count)
                                @php
                                    $pct = round(($count / $total) * 100);
                                    $barColor = $categoryColors[$category] ?? 'bg-indigo-600';
                                @endphp
                                <div>
                                    <div class="flex justify-between items-center text-xs font-semibold text-gray-700 mb-1">
                                        <span>{{ $category }}</span>
                                        <span>{{ $count }} <span class="text-gray-400 font-normal">({{ $pct }}%)</span></span>
                                    </div>
                                    <div class="w-full bg-gray-100 rounded-full h-2.5 overflow-hidden">
                                        <div class="{{ $barColor }} h-2.5 rounded-full transition-all duration-500" style="width: {{ $pct }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Recent Tickets Table -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                            <h3 class="font-bold text-gray-900 text-base">Recent Incident Tickets</h3>
                            <a href="{{ route('tickets.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                                View Table &rarr;
                            </a>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm text-gray-600">
                                <thead class="bg-gray-50 text-xs uppercase font-semibold text-gray-500 border-b border-gray-100">
                                    <tr>
                                        <th class="px-5 py-3">#ID & Title</th>
                                        <th class="px-4 py-3">Category</th>
                                        <th class="px-4 py-3">Priority</th>
                                        <th class="px-4 py-3">Status</th>
                                        <th class="px-4 py-3 text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse($recentTickets as $ticket)
                                        <tr class="hover:bg-gray-50/80 transition">
                                            <td class="px-5 py-3.5">
                                                <div class="font-semibold text-gray-900">
                                                    <a href="{{ route('tickets.show', $ticket) }}" class="hover:text-indigo-600">
                                                        #{{ $ticket->id }} {{ $ticket->title }}
                                                    </a>
                                                </div>
                                                <div class="text-xs text-gray-400 mt-0.5 flex items-center gap-1.5">
                                                    <span>{{ $ticket->location }}</span>
                                                    <span>&bull;</span>
                                                    <span>By {{ $ticket->user->name }}</span>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3.5 whitespace-nowrap">
                                                <span class="text-xs font-medium text-gray-700 bg-gray-100 px-2 py-0.5 rounded">
                                                    {{ $ticket->category }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3.5 whitespace-nowrap">
                                                @if($ticket->priority === 'Critical')
                                                    <span class="px-2 py-0.5 text-xs font-semibold rounded bg-red-100 text-red-700 border border-red-200">Critical</span>
                                                @elseif($ticket->priority === 'High')
                                                    <span class="px-2 py-0.5 text-xs font-semibold rounded bg-orange-100 text-orange-700 border border-orange-200">High</span>
                                                @elseif($ticket->priority === 'Medium')
                                                    <span class="px-2 py-0.5 text-xs font-semibold rounded bg-amber-100 text-amber-700 border border-amber-200">Medium</span>
                                                @else
                                                    <span class="px-2 py-0.5 text-xs font-semibold rounded bg-slate-100 text-slate-700 border border-slate-200">Low</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3.5 whitespace-nowrap">
                                                @if($ticket->status === 'Resolved')
                                                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-800">Resolved</span>
                                                @elseif($ticket->status === 'In Progress')
                                                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-sky-100 text-sky-800">In Progress</span>
                                                @else
                                                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-amber-100 text-amber-800">Open</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                                <a href="{{ route('tickets.show', $ticket) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 px-2.5 py-1 rounded transition">
                                                    Inspect
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-5 py-6 text-center text-gray-400">
                                                No tickets reported yet.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Right 1 Col: Live Observer Activity Feed -->
                <div class="space-y-6">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                        <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-4">
                            <div class="flex items-center gap-2">
                                <span class="flex h-2.5 w-2.5 rounded-full bg-emerald-500 animate-ping"></span>
                                <h3 class="font-bold text-gray-900 text-base">Live Observer Activity</h3>
                            </div>
                            <span class="text-xs bg-indigo-50 text-indigo-700 font-mono font-semibold px-2 py-0.5 rounded">Observer Pattern</span>
                        </div>

                        <div class="flow-root">
                            <ul class="-mb-6">
                                @forelse($recentActivities as $activity)
                                    <li class="relative pb-6">
                                        @if(!$loop->last)
                                            <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                                        @endif
                                        <div class="relative flex items-start space-x-3">
                                            <div class="relative">
                                                <div class="h-8 w-8 rounded-full bg-indigo-100 border border-indigo-200 flex items-center justify-center text-indigo-600">
                                                    @if(str_contains($activity->action, 'Submitted'))
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                                        </svg>
                                                    @else
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                                        </svg>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <div>
                                                    <div class="text-xs font-bold text-gray-900">
                                                        {{ $activity->action }}
                                                    </div>
                                                    <p class="text-xs text-gray-600 mt-0.5">{{ $activity->details }}</p>
                                                </div>
                                                <div class="mt-1 flex items-center gap-1.5 text-xs text-gray-400">
                                                    @if($activity->ticket)
                                                        <a href="{{ route('tickets.show', $activity->ticket) }}" class="font-medium text-indigo-600 hover:underline">
                                                            #{{ $activity->ticket->id }}
                                                        </a>
                                                        <span>&bull;</span>
                                                    @endif
                                                    <span>{{ $activity->user?->name ?? 'System' }}</span>
                                                    <span>&bull;</span>
                                                    <span>{{ $activity->created_at->diffForHumans() }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                @empty
                                    <li class="text-xs text-gray-400 text-center py-4">No audit activities logged yet.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>

                    <!-- Quick Support Info Card -->
                    <div class="bg-gradient-to-br from-indigo-900 to-slate-900 rounded-xl p-5 text-white shadow-sm">
                        <h4 class="font-bold text-sm tracking-wide text-indigo-200 uppercase">Emergency IT Assistance</h4>
                        <p class="text-xs text-slate-300 mt-2 leading-relaxed">
                            For critical server outages or power interruptions in CSE Server Room, contact Network Admin directly or report with <strong class="text-red-400">Critical Priority</strong> for 4-hour SLA dispatch.
                        </p>
                        <div class="mt-4 pt-4 border-t border-indigo-800/60 flex justify-between items-center text-xs text-indigo-300 font-mono">
                            <span>Extension: 4401 / 4402</span>
                            <span>support@ruet.ac.bd</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
