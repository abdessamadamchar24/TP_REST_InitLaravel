<?php

use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

// Une seule ligne génère les 5 routes CRUD
Route::apiResource('todos', \App\Http\Controllers\TodoController::class);
Route::patch('todos/{id}/complete', [TodoController::class, 'complete']);
