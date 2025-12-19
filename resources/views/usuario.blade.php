<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuario {{ $usuario->name }}</title>
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="/assets/css/global.css">
    <link rel="stylesheet" href="/assets/css/inicio.css">
    <link rel="stylesheet" href="/assets/css/publicaciones.css">
</head>
<body>
    <x-header/>

    <main>
        <x-volver-a-inicio/>
        <div id="cajaUsuario">
            <div id="usuario">
                <h4>{{ $usuario->name }}</h4>
                <p>{{ $usuario->email }}</p>
            </div>
            @auth @if (auth()->guard()->user()->id == $usuario->id)
            <x-crear-publicacion/>
            @endif @endauth
        </div>
        <ul>
        @foreach ($publicaciones as $publicacion)
            <li>{{ $publicacion->titulo }}</li>
        @endforeach
        </ul>
    </main>
</body>
</html>
