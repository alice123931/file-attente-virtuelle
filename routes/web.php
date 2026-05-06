<?php

use App\Http\Controllers\Admin\FileAttenteController;
use App\Http\Controllers\Admin\TicketAdminController;
use App\Http\Controllers\Client\TicketController;
use Illuminate\Support\Facades\Route;

// Page d'accueil
Route::get('/', function () {
    return view('welcome');
});

// Redirection après login
Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('client.files.index');
})->middleware(['auth'])->name('dashboard');

// Routes Client
Route::middleware(['auth'])->prefix('client')->name('client.')->group(function () {
    Route::get('/files', [TicketController::class, 'index'])->name('files.index');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::get('/mes-tickets', [TicketController::class, 'mesTickets'])->name('tickets.index');
    Route::delete('/tickets/{ticket}', [TicketController::class, 'destroy'])->name('tickets.destroy');
});

// Routes Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [TicketAdminController::class, 'index'])->name('dashboard');
    Route::resource('files', FileAttenteController::class);
    Route::post('/files/{file}/appeler', [TicketAdminController::class, 'appelerSuivant'])->name('files.appeler');
    Route::patch('/tickets/{ticket}/servi', [TicketAdminController::class, 'marquerServi'])->name('tickets.servi');
});

require __DIR__.'/auth.php';