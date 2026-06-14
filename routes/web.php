<?php

use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TodoController::class, 'index'])->name('todos.index');
Route::post('/tasks', [TodoController::class, 'store'])->name('tasks.store');
Route::patch('/tasks/{todo}/toggle', [TodoController::class, 'toggle'])->name('tasks.toggle');
Route::delete('/tasks/{todo}', [TodoController::class, 'destroy'])->name('tasks.destroy');
