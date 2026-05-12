<?php

use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TodoController::class, 'index'])->name('todos.index');
Route::get('/completed', [TodoController::class, 'index'])->name('todos.completed');
Route::get('/removed', [TodoController::class, 'index'])->name('todos.removed');

Route::post('/todo', [TodoController::class, 'store'])->name('todo.store');
Route::patch('/todo/{todo}', [TodoController::class, 'update'])->name('todo.update');
Route::patch('/todo/{todo}/toggle', [TodoController::class, 'toggle'])->name('todo.toggle');
Route::delete('/todo/{todo}', [TodoController::class, 'destroy'])->name('todo.destroy');

Route::patch('/todo/{id}/restore', [TodoController::class, 'restore'])->name('todo.restore');
Route::delete('/todo/{id}/force', [TodoController::class, 'forceDelete'])->name('todo.force_delete');
