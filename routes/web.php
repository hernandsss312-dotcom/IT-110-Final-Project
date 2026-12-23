<?php

use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProjectController;
use App\Models\Message;
use App\Models\Project;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'projects' => Project::latest()
            ->get(['id', 'title', 'category', 'description', 'project_url', 'image_path']),
    ]);
})->name('home');

Route::post('/contact', [MessageController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('Dashboard', [
            'stats' => [
                'projects' => Project::count(),
                'messages' => Message::count(),
                'unread_messages' => Message::whereNull('read_at')->count(),
            ],
            'recentMessages' => Message::latest()
                ->take(5)
                ->get(['id', 'name', 'email', 'subject', 'read_at', 'created_at']),
        ]);
    })->name('dashboard');

    Route::resource('projects', ProjectController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    Route::get('messages', [MessageController::class, 'index'])
        ->name('messages.index');
    Route::patch('messages/{message}/read', [MessageController::class, 'markAsRead'])
        ->name('messages.read');
    Route::delete('messages/{message}', [MessageController::class, 'destroy'])
        ->name('messages.destroy');
});

require __DIR__.'/settings.php';