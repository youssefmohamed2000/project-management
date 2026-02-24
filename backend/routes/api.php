<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController,
    BoardController,
    TicketController,
    ProjectController
};

Route::get('ping', fn() => response()->json(['message' => 'pong']));


Route::controller(AuthController::class)->group(function () {
    Route::post('register', 'register');
    Route::post('login', 'login')->middleware('throttle:5,1');
});

Route::middleware('auth:sanctum')->group(function () {

    Route::controller(AuthController::class)->group(function () {
        Route::post('logout', 'logout');
        Route::get('me', 'me');
    });

    Route::post('projects/{project}/assign', [ProjectController::class, 'assign']);
    Route::post('tickets/{ticket}/assign', [TicketController::class, 'assign']);

    Route::apiResource('projects', ProjectController::class);
    Route::apiResource('boards', BoardController::class)->except('index', 'show');
    Route::apiResource('tickets', TicketController::class);
});
