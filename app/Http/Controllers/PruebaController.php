<?php

namespace App\\Http\\Controllers;

use App\\Models\\Publicacion;

class PruebaController extends Controller
{
    public function listar() {
        return view('home', ["publicaciones"=>Publicacion::latest()->get()]);
    }
}
