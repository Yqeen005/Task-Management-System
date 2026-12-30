<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'active', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/admin/dashboard', function () {
    return 'Admin Dashboard';
})->middleware(['auth', 'active', 'role:admin']);

Route::get('/manager/dashboard', function () {
    return 'Manager Dashboard';
})->middleware(['auth', 'active', 'role:manager']);

Route::get('/employee/dashboard', function () {
    return 'Employee Dashboard';
})->middleware(['auth', 'active', 'role:employee']);
Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/tasks', [\App\Http\Controllers\TaskController::class, 'index']);
    Route::get('/tasks/{task}', [\App\Http\Controllers\TaskController::class, 'show']);
});