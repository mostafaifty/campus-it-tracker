<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-bold text-2xl text-slate-900 leading-tight flex items-center gap-2.5">
                    <span>Helpdesk Operations Dashboard</span>
                    @if(Auth::user()->role === 'admin')
                        <span class="text-xs px-2.5 py-0.5 rounded-full bg-indigo-50 text-indigo-700 font-bold border border-indigo-200/80">System Administrator</span>
                    @else
                        <span class="text-xs px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold border border-emerald-200/80">Student Portal</span>
                    @endif
                </h2>
                <p class="text-sm text-slate-500 mt-1">Live campus infrastructure status, SLA resolution targets, and audit trail.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('tickets.index') }}" class="px-4 py-2 border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 font-semibold rounded-xl text-sm transition shadow-xs">
                    View All Tickets
                </a>
                <a href="{{ route('tickets.create') }}" class="btn-primary px-4 py-2 rounded-xl text-sm shadow-md shadow-indigo-600/20 flex items-center gap-1.5">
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

            <!-- 4 KPI Cards with .kpi-card & colored top borders -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <!-- Total Tickets -->
                <div class="kpi-card border-t-4 border-t-indigo-500 p-5 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Tickets</p>
                        <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $totalTickets ?? 0 }}</p>
                        <p class="text-xs text-indigo-600 mt-1 font-semibold">Recorded campus issues</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 shadow-xs">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                </div>

                <!-- Open Issues -->
                <div class="kpi-card border-t-4 border-t-amber-500 p-5 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Open (Pending)</p>
                        <p class="text-3xl font-extrabold text-amber-600 mt-1">{{ $openTickets ?? 0 }}</p>
                        <p class="text-xs text-amber-600 mt-1 font-semibold">Awaiting triage / assignment</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600 shadow-xs">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>

                <!-- In Progress -->
                <div class="kpi-card border-t-4 border-t-blue-500 p-5 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">In Progress</p>
                        <p class="text-3xl font-extrabold text-blue-600 mt-1">{{ $inProgressTickets ?? 0 }}</p>
                        <p class="text-xs text-blue-600 mt-1 font-semibold">Technicians investigating</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-600 shadow-xs">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                </div>

                <!-- Resolved -->
                <div class="kpi-card border-t-4 border-t-emerald-500 p-5 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Resolved</p>
                        <p class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $resolvedTickets ?? 0 }}</p>
                        <p class="text-xs text-emerald-600 mt-1 font-semibold">Closed & confirmed fixed</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600 shadow-xs">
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
                    <div class="bg-white rounded-2xl shadow-xs border border-slate-200/80 p-6">
                        <div class="flex items-center justify-between mb-5">
                            <div>
                                <h3 class="font-bold text-slate-900 text-base">Category Incident Distribution</h3>
                                <p class="text-xs text-slate-500 mt-0.5">Campus-wide breakdown of reported engineering issues</p>
                            </div>
                            <span class="text-xs bg-slate-100 text-slate-600 font-semibold px-2.5 py-1 rounded-full border border-slate-200/60">5 Categories</span>
                        </div>

                        <div class="space-y-4">
                            @php
                                $total = max($totalTickets, 1);
                            @endphp

                            @foreach($categoryStats as $category => $count)
                                @php
                                    $pct = round(($count / $total) * 100);
                                @endphp
                                <div>
                                    <div class="flex justify-between items-center text-xs font-semibold text-slate-700 mb-1.5">
                                        <span class="flex items-center gap-2">
                                            @if($category === 'Network & Wi-Fi')
                                                <span class="w-2.5 h-2.5 rounded-full bg-indigo-500"></span>
                                            @elseif($category === 'Lab Hardware')
                                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                                            @elseif($category === 'Software & OS')
                                                <span class="w-2.5 h-2.5 rounded-full bg-sky-500"></span>
                                            @elseif($category === 'Projector & AV')
                                                <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                                            @else
                                                <span class="w-2.5 h-2.5 rounded-full bg-purple-500"></span>
                                            @endif
                                            <span>{{ $category }}</span>
                                        </span>
                                        <span class="font-bold text-slate-900">{{ $count }} <span class="text-slate-400 font-normal">({{ $pct }}%)</span></span>
                                    </div>
                                    <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                                        @if($category === 'Network & Wi-Fi')
                                            <div class="bg-indigo-500 h-2.5 rounded-full transition-all duration-500" style="width: {{ $pct }}%"></div>
                                        @elseif($category === 'Lab Hardware')
                                            <div class="bg-emerald-500 h-2.5 rounded-full transition-all duration-500" style="width: {{ $pct }}%"></div>
                                        @elseif($category === 'Software & OS')
                                            <div class="bg-sky-500 h-2.5 rounded-full transition-all duration-500" style="width: {{ $pct }}%"></div>
                                        @elseif($category === 'Projector & AV')
                                            <div class="bg-amber-500 h-2.5 rounded-full transition-all duration-500" style="width: {{ $pct }}%"></div>
                                        @else
                                            <div class="bg-purple-500 h-2.5 rounded-full transition-all duration-500" style="width: {{ $pct }}%"></div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Recent Tickets Table -->
                    <div class="bg-white rounded-2xl shadow-xs border border-slate-200/80 overflow-hidden">
                        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                            <div>
                                <h3 class="font-bold text-slate-900 text-base">Recent Incident Tickets</h3>
                                <p class="text-xs text-slate-500 mt-0.5">Latest submissions awaiting attention or recently updated</p>
                            </div>
                            <a href="{{ route('tickets.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 transition flex items-center gap-1">
                                <span>Browse All</span>
                                <span>&rarr;</span>
                            </a>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm text-slate-600">
                                <thead class="bg-slate-50/75 text-xs uppercase font-bold text-slate-500 border-b border-slate-200/70">
                                    <tr>
                                        <th class="px-5 py-3.5">#ID & Incident Title</th>
                                        <th class="px-4 py-3.5">Category</th>
                                        <th class="px-4 py-3.5">Priority</th>
                                        <th class="px-4 py-3.5">Status</th>
                                        <th class="px-4 py-3.5 text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse($recentTickets as $ticket)
                                        <tr class="hover:bg-slate-50/80 transition">
                                            <td class="px-5 py-3.5">
                                                <div class="font-semibold text-slate-900">
                                                    <a href="{{ route('tickets.show', $ticket) }}" class="hover:text-indigo-600 transition">
                                                        #{{ $ticket->id }} {{ $ticket->title }}
                                                    </a>
                                                </div>
                                                <div class="text-xs text-slate-400 mt-0.5 flex items-center gap-1.5">
                                                    <span>{{ $ticket->location }}</span>
                                                    <span>&bull;</span>
                                                    <span>By {{ $ticket->user->name }}</span>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3.5 whitespace-nowrap">
                                                <span class="text-xs font-medium text-slate-700 bg-slate-100 px-2.5 py-1 rounded-lg">
                                                    {{ $ticket->category }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3.5 whitespace-nowrap">
                                                @if($ticket->priority === 'Critical')
                                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-rose-50 text-rose-700 border border-rose-200/80">Critical</span>
                                                @elseif($ticket->priority === 'High')
                                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-orange-50 text-orange-700 border border-orange-200/80">High</span>
                                                @elseif($ticket->priority === 'Medium')
                                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-amber-50 text-amber-700 border border-amber-200/80">Medium</span>
                                                @else
                                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-slate-100 text-slate-700 border border-slate-200/80">Low</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3.5 whitespace-nowrap">
                                                @if($ticket->status === 'Resolved')
                                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200/80">Resolved</span>
                                                @elseif($ticket->status === 'In Progress')
                                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-blue-50 text-blue-800 border border-blue-200/80">In Progress</span>
                                                @else
                                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-amber-50 text-amber-800 border border-amber-200/80">Open</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                                <a href="{{ route('tickets.show', $ticket) }}" class="inline-flex items-center text-xs font-bold text-indigo-700 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-lg transition border border-indigo-200/60 shadow-2xs">
                                                    Inspect
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-5 py-8 text-center text-slate-400">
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
                    <div class="bg-white rounded-2xl shadow-xs border border-slate-200/80 p-5">
                        <div class="flex items-center justify-between pb-3.5 border-b border-slate-100 mb-4">
                            <div class="flex items-center gap-2">
                                <span class="flex h-2.5 w-2.5 rounded-full bg-emerald-500 animate-ping"></span>
                                <h3 class="font-bold text-slate-900 text-base">Live Observer Activity</h3>
                            </div>
                            <span class="text-[11px] bg-indigo-50 text-indigo-700 font-mono font-semibold px-2 py-0.5 rounded-md border border-indigo-100">Observer Pattern</span>
                        </div>

                        <div class="flow-root">
                            <ul class="-mb-6">
                                @forelse($recentActivities as $activity)
                                    <li class="relative pb-6">
                                        @if(!$loop->last)
                                            <!-- Vertical timeline connector line -->
                                            <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-slate-200" aria-hidden="true"></span>
                                        @endif
                                        <div class="relative flex items-start space-x-3">
                                            <div class="relative">
                                                <div class="h-8 w-8 rounded-full bg-indigo-50 border border-indigo-200 flex items-center justify-center text-indigo-600 shadow-2xs">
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
                                                    <div class="text-xs font-bold text-slate-900">
                                                        {{ $activity->action }}
                                                    </div>
                                                    <p class="text-xs text-slate-600 mt-0.5">{{ $activity->details }}</p>
                                                </div>
                                                <div class="mt-1 flex items-center gap-1.5 text-[11px] text-slate-400">
                                                    @if($activity->ticket)
                                                        <a href="{{ route('tickets.show', $activity->ticket) }}" class="font-bold text-indigo-600 hover:underline">
                                                            #{{ $activity->ticket->id }}
                                                        </a>
                                                        <span>&bull;</span>
                                                    @endif
                                                    <span class="font-medium text-slate-600">{{ $activity->user?->name ?? 'System' }}</span>
                                                    <span>&bull;</span>
                                                    <span>{{ $activity->created_at->diffForHumans() }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                @empty
                                    <li class="text-xs text-slate-400 text-center py-4">No audit activities logged yet.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>

                    <!-- Quick Support Info Card -->
                    <div class="bg-gradient-to-br from-indigo-900 via-slate-900 to-slate-950 rounded-2xl p-5 text-white shadow-sm border border-indigo-800/40">
                        <div class="flex items-center gap-2 text-indigo-300 text-xs font-bold uppercase tracking-wider">
                            <span class="w-2 h-2 rounded-full bg-indigo-400"></span>
                            <span>Emergency IT Dispatch</span>
                        </div>
                        <p class="text-xs text-slate-300 mt-2.5 leading-relaxed">
                            For lab-wide power or switch failures in CSE Building or Server Room, report with <strong class="text-rose-400">Critical Priority</strong> for fast-track 4-hour SLA response.
                        </p>
                        <div class="mt-4 pt-4 border-t border-indigo-800/60 flex justify-between items-center text-xs text-indigo-300 font-mono">
                            <span>Ext: 4401 / 4402</span>
                            <span>support@ruet.ac.bd</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
