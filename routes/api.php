<?php
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::apiResource('tasks', TaskController::class);

Route::post('tasks/{task}/complete', [TaskController::class, 'complete'])
    ->name('tasks.complete');
