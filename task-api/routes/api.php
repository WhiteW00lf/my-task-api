<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/tasks', [App\Http\Controllers\TaskController::class, 'index'])->middleware('auth:sanctum');
Route::post('/tasks', [App\Http\Controllers\TaskController::class, 'store'])->middleware('auth:sanctum');
Route::get('/tasks/{task}', [App\Http\Controllers\TaskController::class, 'show'])->middleware('auth:sanctum');
Route::patch('/tasks/{task}', [App\Http\Controllers\TaskController::class, 'update'])->middleware('auth:sanctum');
Route::delete('/tasks/{task}', [App\Http\Controllers\TaskController::class, 'destroy'])->middleware('auth:sanctum');
Route::post('/signup', [App\Http\Controllers\SignupController::class, 'signup']);
Route::post('/login', [App\Http\Controllers\LoginController::class, 'login']);

Route::get('/me', function (Request $request) {
    return response()->json($request->user()->only(['id', 'name', 'email']));
})->middleware('auth:sanctum');
Route::post('/logout', [App\Http\Controllers\LoginController::class, 'logout'])->middleware('auth:sanctum') ;
