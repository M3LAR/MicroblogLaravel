<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
}) -> name("Inicio");

Route::get('/login', function () { return view('login'); }) -> name("Iniciar sesion");
Route::post('/login', [UserController::class, "login"]) -> name("Logica iniciar sesion");
Route::get('/register', function () { return view('register'); }) -> name("Registrarse");
Route::post('/register', [UserController::class, "register"]) -> name("Logica registrarse");
Route::post('/logout', [UserController::class, "logout"]) -> name("Logica cerrar sesion");
