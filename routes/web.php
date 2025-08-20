<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\SubtaskController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Route::get('/', function () {
//     return view('todo');
// });

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Todo application route
Route::get('/', function () {
    return view('todo');
})->middleware(['auth'])->name('todo');

// Task API routes (protected by auth middleware)
Route::middleware('auth')->group(function () {
    // Task routes
    Route::get('/api/tasks', [TaskController::class, 'index']);
    Route::post('/api/tasks', [TaskController::class, 'store']);
    Route::put('/api/tasks/{task}', [TaskController::class, 'update']);
    Route::patch('/api/tasks/{task}/toggle', [TaskController::class, 'toggle']);
    Route::delete('/api/tasks/{task}', [TaskController::class, 'destroy']);
    Route::delete('/api/tasks/clear/completed', [TaskController::class, 'clearCompleted']);

    // Subtask routes
    Route::post('/api/subtasks', [SubtaskController::class, 'store']);
    Route::put('/api/subtasks/{subtask}', [SubtaskController::class, 'update']);
    Route::patch('/api/subtasks/{subtask}/toggle', [SubtaskController::class, 'toggle']);
    Route::delete('/api/subtasks/{subtask}', [SubtaskController::class, 'destroy']);

    // Profile routes (from Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
