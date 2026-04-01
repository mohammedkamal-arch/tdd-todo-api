<?php

use App\Http\Controllers\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/tasks', [TaskController::class, 'create'])->middleware('auth:sanctum');
