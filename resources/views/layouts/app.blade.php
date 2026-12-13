<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Trabajo en Huancayo') · LABORAWEB</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header>
    <a class="marca" href="{{ route('ofertas.index') }}">LABORA<span>WEB</span></a>
    <nav>
        <a href="{{ route('ofertas.index') }}">Ofertas</a>
        @auth
            @if (auth()->user()->esContratista())
                <a href="{{ route('ofertas.mias') }}">Mis ofertas</a>
                <a href="{{ route('ofertas.create') }}">Publicar</a>
            @else
                <a href="{{ route('postulaciones.index') }}">Mis postulaciones</a>
            @endif
            <form method="POST" action="{{ route('salir') }}">@csrf<button class="enlace">Salir ({{ auth()->user()->name }})</button></form>
        @else
            <a href="{{ route('login') }}">Ingresar</a>
            <a href="{{ route('registro') }}">Crear cuenta</a>
        @endauth
    </nav>
</header>
<main>
    @if (session('ok'))<p class="aviso ok">{{ session('ok') }}</p>@endif
    @if ($errors->any())
        <ul class="aviso error">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    @endif
    @yield('contenido')
</main>
<footer>LABORAWEB · Conectamos trabajadores y contratistas de Huancayo</footer>
</body>
</html>
