<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

Route::resource('/menu', MenuController::class)->middleware('auth:sanctum')->except('index', 'destroy');
Route::resource('/menu', MenuController::class)->only('index');
Route::resource('/menu', MenuController::class)->only('destroy')->middleware('auth:sanctum');
