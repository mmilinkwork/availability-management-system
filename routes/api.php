<?php

use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\UserRegisterController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('/register', UserRegisterController::class)->name('register');
Route::post('/login', [AuthenticationController::class, 'store'])->name('login');
Route::middleware('auth:sanctum')->delete('/logout', [AuthenticationController::class, 'destroy'])->name('logout');
