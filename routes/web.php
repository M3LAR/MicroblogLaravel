<?php

use App\Http\Controllers\PruebaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $publicaciones = auth()->guard()->check()
        ? auth()->guard()->user()->publicaciones()->latest()->get()
        : [];
    return view('home', [ "publicaciones"=> $publicaciones ]);
}) -> name("Inicio");

Route::get('/prueba-listado', [PruebaController::class, "listar"]) -> name("Listado de prueba");

Route::get('/login', function () { return view('login'); }) -> name("Iniciar sesion");
Route::post('/login', [UserController::class, "login"]) -> name("Logica iniciar sesion");
Route::get('/register', function () { return view('register'); }) -> name("Registrarse");
Route::post('/register', [UserController::class, "register"]) -> name("Logica registrarse");
Route::post('/logout', [UserController::class, "logout"]) -> name("Logica cerrar sesion");
