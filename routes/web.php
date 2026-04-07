<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('home');

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

Route::middleware('role:admin,treasurer')->group(function () {
Route::resource('members', \App\Http\Controllers\MemberController::class);
        Route::resource('fund-collections', \App\Http\Controllers\FundCollectionController::class);
        Route::resource('expenses', \App\Http\Controllers\ExpenseController::class);
        Route::resource('budgets', \App\Http\Controllers\BudgetController::class);
    });

Route::middleware('role:admin')->group(function () {
        Route::get('/reports/financial', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.financial');

        Route::get('/reports/financial/pdf', [\App\Http\Controllers\ReportController::class, 'financialPdf'])->name('reports.financial.pdf');
    });
});

require __DIR__.'/auth.php';
