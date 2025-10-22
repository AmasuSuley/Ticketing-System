<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TicketCommentController;

use Illuminate\Support\Facades\Mail;





Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('agents', AgentController::class);


Route::resource('tickets', TicketController::class);



Route::post('/tickets/{ticket}/comments', [TicketCommentController::class, 'store'])->name('ticket_comments.store');


Route::get('/notifications/read-all', function () {
    Auth::user()->unreadNotifications->markAsRead();
    return back();
})->name('notifications.readAll');


require __DIR__.'/auth.php';
