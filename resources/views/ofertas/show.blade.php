@extends('layouts.app')
@section('titulo', $oferta->titulo)
@section('contenido')
<article class="tarjeta">
    <h1>{{ $oferta->titulo }}</h1>
    <p class="meta">{{ $oferta->categoria }} · {{ $oferta->distrito }} · {{ ucfirst($oferta->estado) }}</p>
    <p class="pago">S/ {{ number_format($oferta->pago, 2) }}</p>
    <p class="texto">{{ $oferta->descripcion }}</p>
    <p>Publicado por <strong>{{ $oferta->contratista->name }}</strong></p>
    @if ($esDueno)
        <div class="acciones">
            <a class="boton" href="{{ route('ofertas.edit', $oferta) }}">Editar</a>
            <form method="POST" action="{{ route('ofertas.destroy', $oferta) }}" onsubmit="return confirm('¿Eliminar esta oferta?')">
                @csrf @method('DELETE')<button class="peligro">Eliminar</button>
            </form>
        </div>
    @endif
</article>

@if ($esDueno)
    <h2>Postulantes ({{ $postulantes->count() }})</h2>
    @foreach ($postulantes as $p)
        <article class="tarjeta">
            <h3>{{ $p->trabajador->name }} <span class="etiqueta {{ $p->estado }}">{{ $p->estado }}</span></h3>
            <p class="texto">{{ $p->mensaje }}</p>
            <p>Celular: {{ $p->trabajador->telefono }}</p>
            <div class="acciones">
                @foreach (['aceptada' => 'Aceptar', 'rechazada' => 'Rechazar'] as $estado => $texto)
                    <form method="POST" action="{{ route('postulaciones.estado', $p) }}">
                        @csrf @method('PATCH')<input type="hidden" name="estado" value="{{ $estado }}">
                        <button @class(['peligro' => $estado === 'rechazada'])>{{ $texto }}</button>
                    </form>
                @endforeach
            </div>
        </article>
    @endforeach
@elseif ($miPostulacion)
    <p class="aviso ok">Ya postulaste. <a href="{{ route('postulaciones.index') }}">Ver mis postulaciones</a></p>
@elseif (auth()->user()?->rol === 'trabajador' && $oferta->estado === 'abierta')
    <form class="tarjeta" method="POST" action="{{ route('postulaciones.store', $oferta) }}">
        @csrf
        <label>Preséntate al contratista <textarea name="mensaje" rows="4" maxlength="1000" required>{{ old('mensaje') }}</textarea></label>
        <button>Postular</button>
    </form>
@elseif (! auth()->check())
    <p><a class="boton" href="{{ route('login') }}">Ingresa para postular</a></p>
@endif
@endsection
