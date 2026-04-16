<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\RecordController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});



Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');




Route::middleware('auth')->group(function () {
    Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
        // Access Control Routes
        Route::get('/access-control', [\App\Http\Controllers\Admin\AccessControlController::class, 'index'])->name('access-control.index');
        Route::put('/access-control/{user}/role', [\App\Http\Controllers\Admin\AccessControlController::class, 'updateRole'])->name('access-control.update-role');

        Route::post('users/{user}/toggle-status', [\App\Http\Controllers\Admin\UserController::class, 'toggleStatus'])->name('users.toggle-status');
        
        // Enhanced Transaction Management
        Route::resource('transactions', \App\Http\Controllers\TransactionController::class);
        Route::post('transactions/{transaction}/soft-delete', [\App\Http\Controllers\TransactionController::class, 'softDelete'])->name('transactions.soft-delete');
        
        Route::resource('deposits', \App\Http\Controllers\DepositController::class)->only(['edit', 'update', 'destroy']);
    });


    Route::middleware(['auth', 'admin'])->prefix('accounts')->name('accounts.')->group(function () {
        Route::get('/', [\App\Http\Controllers\AccountController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\AccountController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\AccountController::class, 'store'])->name('store');
        Route::post('/{user}/toggle', [\App\Http\Controllers\AccountController::class, 'toggleActive'])->name('toggle');
        Route::delete('/{user}', [\App\Http\Controllers\AccountController::class, 'destroy'])->name('destroy');
    });
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Dashboard Routes

    Route::get('/import', [ImportController::class, 'index'])->name('import.excel');
    Route::post('/import/preview', [ImportController::class, 'preview'])->name('import.preview');
    Route::post('/import', [ImportController::class, 'store'])->name('import.store');

// User records (limited)
Route::middleware('admin')->resource('admin.records', RecordController::class)->only(['edit', 'update']);
Route::resource('records', RecordController::class)->only(['index', 'create', 'store', 'destroy']);

Route::middleware('auth')->group(function () {
    Route::get('/cheques', [ChequeController::class, 'index'])->name('cheques.index');
    Route::post('/cheques', [ChequeController::class, 'store'])->name('cheques.store');
    Route::get('/cheques/list', [ChequeController::class, 'fetchCheques'])->name('cheques.list');
    Route::get('/cheques/search', [ChequeController::class, 'search'])->name('cheques.search');
});

// New features
Route::get('/transactions', [\App\Http\Controllers\TransactionController::class, 'index'])->name('transactions.index');
Route::post('/transactions/store', [\App\Http\Controllers\TransactionController::class, 'store'])->name('transactions.store');
Route::get('/transactions/list', [\App\Http\Controllers\TransactionController::class, 'fetchTransactions'])->name('transactions.fetch');
Route::resource('deposits', \App\Http\Controllers\DepositController::class)->only(['index', 'store']);
Route::get('/deposits/fetch', [\App\Http\Controllers\DepositController::class, 'fetchDeposits'])->name('deposits.fetch');



});


require __DIR__.'/auth.php';
