<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\TodoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::post('todo/create', [TodoController::class, 'create']);
Route::get('todo/list', [TodoController::class, 'list']);
Route::get('todo/{id}', [TodoController::class, 'details']);
// Route::post('todo/{id}/update', [TodoController::class, 'update']);
