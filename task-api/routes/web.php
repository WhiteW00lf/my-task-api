<?php

use Illuminate\Support\Facades\Route;

Route::get('/health', function() {
    return response()->json([
        'status' => 'ok',
        'service' => 'task-api',
    ]);
});


Route::get('/tasks', [App\Http\Controllers\TaskController::class, 'index']);

