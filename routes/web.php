<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// routes/web.php
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;

Route::get('/', fn() => redirect()->route('projects.index'));

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');

    Route::post('/projects/{project}/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::post('/projects/{project}/tasks/reorder', [TaskController::class, 'reorder'])->name('tasks.reorder');
    Route::delete('/projects/{project}/tasks/{task}', [TaskController::class, 'destroy'])
        ->name('tasks.destroy');
});
