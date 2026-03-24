<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CustomerController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    $totalCustomers = \App\Models\Customer::count();
    $bySituation = \Illuminate\Support\Facades\DB::table('customers')
        ->select('situation', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
        ->groupBy('situation')
        ->pluck('total', 'situation');

    return Inertia::render('Dashboard', [
        'totalCustomers' => $totalCustomers,
        'bySituation' => $bySituation
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::resource('customers', CustomerController::class);
    Route::post('customers/import', [\App\Http\Controllers\CustomerImportController::class, 'store'])->name('customers.import');
});

require __DIR__.'/auth.php';
