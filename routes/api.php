<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\FeatureController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Public endpoints
Route::post('/company/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Authenticated endpoints
Route::middleware('auth:sanctum')->group(function () {
    // Plans endpoints
    Route::get('/plans', [PlanController::class, 'index']);

    // Subscription endpoints
    Route::post('/subscribe', [SubscriptionController::class, 'subscribe'])->middleware('role:admin');

    // Features endpoints
    Route::get('/features', [FeatureController::class, 'index']);

    // User management endpoints
    Route::middleware('role:admin,manager')
        ->get('/company/users', [UserController::class, 'index']);

    Route::middleware('role:admin')
        ->post('/company/users', [UserController::class, 'store']);
});
