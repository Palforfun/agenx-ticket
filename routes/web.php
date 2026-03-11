<?php

use App\Http\Controllers\Admin\TicketController;
use App\Http\Controllers\CheckinController;
use App\Http\Controllers\PublicTicketController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicTicketController::class, 'create'])->name('public.form');
Route::post('/book', [PublicTicketController::class, 'store'])->name('public.store');
Route::get('/ticket/{ticket_code}', [PublicTicketController::class, 'show'])->name('public.ticket');

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('/admin/tickets', TicketController::class);

    Route::get('/checkin', [CheckinController::class, 'index'])->name('checkin.index');
    Route::post('/checkin', [CheckinController::class, 'process'])->name('checkin.process');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});