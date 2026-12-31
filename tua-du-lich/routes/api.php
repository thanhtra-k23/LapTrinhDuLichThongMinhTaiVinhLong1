<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
use App\Http\Controllers\Api\DiemDenController;

Route::prefix('v1')->group(function () {
    Route::get('/destinations', [DiemDenController::class, 'index']);
    Route::get('/destinations/{id}', [DiemDenController::class, 'show']);
    Route::get('/tours', [DiemDenController::class, 'tours']);
    Route::post('/ai-planner/generate', [DiemDenController::class, 'generateTrip']);
});
