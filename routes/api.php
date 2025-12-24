<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\Auth\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);
    });
    Route::prefix('roles')->group(function () {
        Route::get('/', [RolesController::class, 'getRoles']);
        Route::post('/', [RolesController::class, 'createRole'])->middleware(['auth:sanctum', 'can:manage_users']);
        Route::post('/assign-permission', [RolesController::class, 'assignPermissionToRole'])->middleware(['auth:sanctum', 'can:manage_users']);
    });
    Route::prefix('statuses')->group(function () {
        Route::get('/', [StatusController::class, 'getStatuses']);
        Route::post('/', [StatusController::class, 'createStatus'])->middleware(['auth:sanctum', 'can:manage_users']);
    });
    Route::prefix('tasks')->group(function () {
        Route::get('/', [TaskController::class, 'findTask']);
        Route::post('/', [TaskController::class, 'CreateTask']);
        Route::put('/', [TaskController::class, 'updateTask']);
        Route::delete('/{id}', [TaskController::class, 'deleteTask']);
    });
});
