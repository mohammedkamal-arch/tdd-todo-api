<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [TaskController::class, 'login'])->middleware('guest:sanctum');
Route::post('/logout', [TaskController::class, 'logout'])->middleware('auth:sanctum');

Route::post('/tasks', [TaskController::class, 'create'])->middleware('auth:sanctum');
Route::get('/tasks', [TaskController::class, 'getAll'])->middleware('auth:sanctum');
