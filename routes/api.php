<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;



Route::get('/tasks',[TaskController::Class,'index']);
Route::get('/tasks/{id}',[TaskController::Class,'show']);
Route::post('/tasks',[TaskController::Class,'store']);
Route::PATCH('/tasks/{id}/status',[TaskController::Class,'updateStatus']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
