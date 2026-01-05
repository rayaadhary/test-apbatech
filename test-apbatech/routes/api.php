<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SoalController;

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

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

// Route::post('users', [UserController::class, 'store']);
Route::resource("users", UserController::class);
Route::post("sort-array", [SoalController::class, 'sortArray']);
Route::post("terbilang", [SoalController::class, 'terbilang']);
Route::post("clean-character", [SoalController::class, 'cleaningCharacter']);

Route::group(
    [
        "middleware" => "api",
        "prefix" => "auth",
    ],
    function ($router) {
        Route::post("login", [AuthController::class, 'login']);
        Route::post("logout", [AuthController::class, 'logout']);
        Route::post("refresh", [AuthController::class, 'refresh']);
        Route::post("me", [AuthController::class, 'me']);
    },
);
