<?php

use App\Http\Controllers\TaskWebController;


use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/', [TaskWebController::class, 'index']);
Route::post('/tasks', [TaskWebController::class, 'store']);
Route::patch('/tasks/{task}/status', [TaskWebController::class, 'updateStatus']);