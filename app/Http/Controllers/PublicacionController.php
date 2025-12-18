<?php

namespace App\Http\Controllers;

use App\Models\Publicacion;
use App\Models\User;
use Illuminate\Http\Request;

class PublicacionController extends Controller
{
    public function crearPublicacion(Request $peticion) {
        $camposRecibidos = $peticion->validate([
            "titulo" => "required",
            "cuerpo" => "required"
        ]);

        $camposRecibidos["titulo"] = strip_tags($camposRecibidos["titulo"]);
        $camposRecibidos["cuerpo"] = strip_tags($camposRecibidos["cuerpo"]);
        $camposRecibidos["id_usuario"] = auth()->guard()->id();
        Publicacion::create($camposRecibidos);

        return redirect("/");
    }
}
