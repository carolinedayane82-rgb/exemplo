<?php

use App\Http\Controllers\RegistrarController;
use illuminate\support\facades\Route;
use App\Http\Controllers\SenacController;

Route::get('/', function () {
    return view('welcome');
});

/**
 * GET
 * POST
 * PATCH
 * DELETE
 */
Route::get("/senac", [SenacController::class, 'home']);
Route::post("/senac", [SenacController::class, 'login']);
Route::post("/senac/registrar", [RegistrarController::class, 'index']);