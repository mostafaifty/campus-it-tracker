<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use App\Models\ActivityLog;
use App\Models\Ticket;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $categories = [
        'Network & Wi-Fi',
        'Lab Hardware',
        'Software & OS',
        'Projector & AV',
        'Account & Email',
    ];

    $dbCounts = Ticket::select('category', DB::raw('count(*) as count'))
        ->groupBy('category')
        ->pluck('count', 'category')
        ->toArray();

    $categoryStats = [];
    foreach ($categories as $cat) {
        $categoryStats[$cat] = $dbCounts[$cat] ?? 0;
    }

    return view('dashboard', [
        'totalTickets' => Ticket::count(),
        'openTickets' => Ticket::where('status', 'Open')->count(),
        'inProgressTickets' => Ticket::where('status', 'In Progress')->count(),
        'resolvedTickets' => Ticket::where('status', 'Resolved')->count(),
        'categoryStats' => $categoryStats,
        'recentTickets' => Ticket::with(['user', 'assignee'])->latest()->take(5)->get(),
        'recentActivities' => ActivityLog::with(['ticket', 'user'])->latest()->take(6)->get(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('tickets', TicketController::class)->only(['index', 'create', 'store', 'show']);
    Route::patch('/tickets/{ticket}/status', [TicketController::class, 'updateStatus'])->name('tickets.status');
    Route::post('/tickets/{ticket}/comments', [TicketController::class, 'storeComment'])->name('tickets.comments');
});

require __DIR__.'/auth.php';
