<?php
use App\Http\Controllers\{ProfileController,DashboardController,CompanyController,DepartmentController,UserController,TaskController,TaskCommentController,NotificationController};
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::middleware(['auth','active'])->group(function () {
    Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');
    foreach (['admin','manager','employee'] as $role) {
        Route::get("/$role/dashboard",[DashboardController::class,'index'])->middleware("role:$role");
    }
    Route::get('/profile',[ProfileController::class,'edit'])->name('profile.edit');
    Route::patch('/profile',[ProfileController::class,'update'])->name('profile.update');
    Route::delete('/profile',[ProfileController::class,'destroy'])->name('profile.destroy');

    Route::middleware('can:manage-organization')->group(function () {
        Route::resource('companies',CompanyController::class);
        Route::resource('departments',DepartmentController::class);
        Route::patch('users/{user}/toggle',[UserController::class,'toggle'])->name('users.toggle');
        Route::patch('users/{user}/reset-password',[UserController::class,'resetPassword'])->name('users.reset-password');
        Route::resource('users',UserController::class);
    });
    Route::get('tasks/trash',[TaskController::class,'trash'])->name('tasks.trash');
    Route::patch('tasks/{task}/restore',[TaskController::class,'restore'])->withTrashed()->name('tasks.restore');
    Route::delete('tasks/{task}/force',[TaskController::class,'forceDelete'])->withTrashed()->name('tasks.force');
    Route::patch('tasks/{task}/status',[TaskController::class,'updateStatus'])->name('tasks.status');
    Route::resource('tasks',TaskController::class);
    Route::resource('tasks.comments',TaskCommentController::class)->only(['store','destroy'])->shallow();

    Route::get('notifications',[NotificationController::class,'index'])->name('notifications.index');
    Route::patch('notifications/read-all',[NotificationController::class,'readAll'])->name('notifications.read-all');
    Route::patch('notifications/{notification}/open',[NotificationController::class,'open'])->name('notifications.open');
});

require __DIR__.'/auth.php';
