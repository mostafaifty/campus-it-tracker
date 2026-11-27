<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Campus IT Issue Tracker | RUET Helpdesk Portal</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full text-slate-100 font-sans antialiased bg-gradient-to-br from-slate-950 via-indigo-950 to-slate-900 flex flex-col justify-between selection:bg-indigo-500 selection:text-white relative overflow-x-hidden">

    <!-- Top Navigation Bar -->
    <header class="border-b border-slate-800/80 bg-slate-950/70 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 to-blue-600 flex items-center justify-center text-white shadow-lg shadow-indigo-500/25">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div>
                    <span class="font-extrabold text-lg text-white tracking-tight">RUET <span class="bg-gradient-to-r from-indigo-400 to-cyan-300 bg-clip-text text-transparent">Helpdesk</span></span>
                    <span class="hidden sm:inline-block ml-2 text-[11px] uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-slate-800/80 text-slate-300 border border-slate-700/80 font-medium">Enterprise Campus Portal</span>
                </div>
            </div>

            <nav class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary px-4 py-2 rounded-xl text-sm shadow-md shadow-indigo-600/30">
                        Open Dashboard &rarr;
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl text-slate-300 hover:text-white hover:bg-slate-800/80 text-sm font-medium transition border border-transparent hover:border-slate-700">
                        Log In
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-primary px-4 py-2 rounded-xl text-sm shadow-md shadow-indigo-600/30">
                            Register Student
                        </a>
                    @endif
                @endauth
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <main class="flex-grow">
        <section class="relative overflow-hidden py-16 sm:py-24">
            <!-- Subtle Radial Glow Accents -->
            <div class="absolute -top-40 left-1/2 -translate-x-1/2 w-[800px] h-[500px] bg-indigo-500/15 blur-[120px] rounded-full pointer-events-none"></div>
            <div class="absolute top-1/2 -left-40 w-[500px] h-[500px] bg-blue-500/10 blur-[140px] rounded-full pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center max-w-3xl mx-auto">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-indigo-950/80 border border-indigo-700/50 text-indigo-300 text-xs font-semibold mb-6 shadow-sm">
                        <span class="flex h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        RUET Campus IT Infrastructure Operations
                    </div>

                    <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight text-white mb-6 leading-tight">
                        Intelligent Helpdesk & <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 via-sky-300 to-cyan-300">Incident Tracker</span>
                    </h1>

                    <p class="text-lg sm:text-xl text-slate-300 mb-10 leading-relaxed font-normal">
                        An enterprise-grade SaaS IT ticketing portal designed with behavioral design patterns (Strategy SLA Engine, Observer Audit Trail, and Factory generation) for laboratories, lecture theatres, and campus networks.
                    </p>

                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                        @auth
                            <a href="{{ route('tickets.create') }}" class="btn-primary w-full sm:w-auto px-7 py-3.5 rounded-xl font-bold text-base shadow-lg shadow-indigo-600/30">
                                + Report New IT Issue
                            </a>
                            <a href="{{ route('tickets.index') }}" class="w-full sm:w-auto px-7 py-3.5 rounded-xl bg-slate-900/80 hover:bg-slate-800 border border-slate-700/80 text-slate-200 font-semibold text-base transition backdrop-blur-sm">
                                View Your Tickets
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn-primary w-full sm:w-auto px-7 py-3.5 rounded-xl font-bold text-base shadow-lg shadow-indigo-600/30">
                                Log In to Portal &rarr;
                            </a>
                            <a href="{{ route('register') }}" class="w-full sm:w-auto px-7 py-3.5 rounded-xl bg-slate-900/80 hover:bg-slate-800 border border-slate-700/80 text-slate-200 font-semibold text-base transition backdrop-blur-sm">
                                Create Student Account
                            </a>
                        @endauth
                    </div>

                    <!-- Demo Credentials Pill -->
                    <div class="mt-10 inline-flex flex-wrap items-center justify-center gap-3 text-xs bg-slate-950/70 border border-slate-800 rounded-2xl px-5 py-3 text-slate-400 shadow-inner backdrop-blur-md">
                        <span class="font-bold text-slate-300 uppercase tracking-wider text-[11px]">Demo Logins:</span>
                        <span class="bg-indigo-950/90 border border-indigo-700/60 text-indigo-300 px-3 py-1 rounded-lg font-mono">admin@ruet.ac.bd / password (Admin)</span>
                        <span class="bg-emerald-950/90 border border-emerald-700/60 text-emerald-300 px-3 py-1 rounded-lg font-mono">student@ruet.ac.bd / password (Student)</span>
                    </div>
                </div>

                <!-- Feature Grid: Styled with .glass-panel -->
                <div class="mt-20 grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Feature 1: Strategy SLA Engine -->
                    <div class="glass-panel p-8 rounded-2xl hover:border-indigo-400/40 hover:bg-white/[0.13] transition-all duration-300 shadow-xl group">
                        <div class="w-12 h-12 rounded-xl bg-indigo-500/20 border border-indigo-500/30 flex items-center justify-center text-indigo-400 mb-6 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-2">SLA Priority Strategy</h3>
                        <p class="text-slate-300 text-sm leading-relaxed">
                            Dynamic Strategy Pattern with <code class="text-indigo-300 font-mono text-xs">PriorityStrategy</code>, <code class="text-indigo-300 font-mono text-xs">VipPriority</code> (4h-12h targets), and <code class="text-indigo-300 font-mono text-xs">StandardPriority</code> (24h-72h targets) calibrated by user rank and issue severity.
                        </p>
                    </div>

                    <!-- Feature 2: Observer Audit Logs -->
                    <div class="glass-panel p-8 rounded-2xl hover:border-cyan-400/40 hover:bg-white/[0.13] transition-all duration-300 shadow-xl group">
                        <div class="w-12 h-12 rounded-xl bg-cyan-500/20 border border-cyan-500/30 flex items-center justify-center text-cyan-400 mb-6 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-2">Real-Time Audit Observer</h3>
                        <p class="text-slate-300 text-sm leading-relaxed">
                            Eloquent <code class="text-cyan-300 font-mono text-xs">TicketObserver</code> automatically writes persistent audit records to <code class="text-cyan-300 font-mono text-xs">activity_logs</code> on ticket creation and status transitions, dispatching notification broadcasts.
                        </p>
                    </div>

                    <!-- Feature 3: RBAC Helpdesk -->
                    <div class="glass-panel p-8 rounded-2xl hover:border-emerald-400/40 hover:bg-white/[0.13] transition-all duration-300 shadow-xl group">
                        <div class="w-12 h-12 rounded-xl bg-emerald-500/20 border border-emerald-500/30 flex items-center justify-center text-emerald-400 mb-6 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-2">Strict Role-Based Access</h3>
                        <p class="text-slate-300 text-sm leading-relaxed">
                            Guarded routes ensuring Students create & track their incidents while IT Administrators triage, assign staff, post technician updates, and mark issues as <code class="text-emerald-300 font-mono text-xs">Resolved</code>.
                        </p>
                    </div>
                </div>

                <!-- Campus Locations Banner -->
                <div class="mt-16 p-6 rounded-2xl bg-slate-900/40 border border-slate-800/80 flex flex-wrap items-center justify-around gap-4 text-xs font-semibold text-slate-400 backdrop-blur-sm">
                    <span class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-indigo-500 shadow-sm shadow-indigo-500/50"></span> CSE Building (Labs 301-304)</span>
                    <span class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-cyan-500 shadow-sm shadow-cyan-500/50"></span> Central Library & Server Room</span>
                    <span class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shadow-sm shadow-emerald-500/50"></span> Residential Halls (Wi-Fi Backbone)</span>
                    <span class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-amber-500 shadow-sm shadow-amber-500/50"></span> Central Auditorium & Lecture Theatres</span>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-800/80 bg-slate-950/80 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs text-slate-500">
            <p>Rajshahi University of Engineering & Technology &bull; Department of Computer Science & Engineering</p>
            <p class="mt-1 text-slate-600">Software Engineering Lab Project &bull; Campus IT Issue Tracker System</p>
        </div>
    </footer>
</body>
</html>
