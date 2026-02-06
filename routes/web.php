<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\FineController;
use App\Http\Controllers\StaffController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Books
Route::resource('books', BookController::class);

// Members
Route::resource('members', MemberController::class);

// Loans
Route::resource('loans', LoanController::class)->except(['edit', 'update', 'destroy']);
Route::post('loans/{loan}/return', [LoanController::class, 'return'])->name('loans.return');

// Reservations
Route::resource('reservations', ReservationController::class)->only(['index', 'create', 'store', 'show']);
Route::post('reservations/{reservation}/update-status', [ReservationController::class, 'updateStatus'])->name('reservations.update-status');

// Fines
Route::get('fines', [FineController::class, 'index'])->name('fines.index');
Route::post('fines/generate', [FineController::class, 'generateOverdueFines'])->name('fines.generate');
Route::post('fines/{fine}/mark-paid', [FineController::class, 'markAsPaid'])->name('fines.mark-paid');
Route::post('fines/{fine}/waive', [FineController::class, 'waive'])->name('fines.waive');

// Staff
Route::get('staff', [StaffController::class, 'index'])->name('staff.index');
Route::get('staff/create', [StaffController::class, 'create'])->name('staff.create');
Route::post('staff', [StaffController::class, 'store'])->name('staff.store');
