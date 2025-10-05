<?php


use App\Http\Controllers\Api\TestController;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/test', [TestController::class, 'index']);
Route::post('/login', [AuthController::class, 'login']);
