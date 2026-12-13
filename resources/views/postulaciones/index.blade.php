@extends('layouts.app')
@section('titulo', 'Mis postulaciones')
@section('contenido')
<h1>Mis postulaciones</h1>
@forelse ($postulaciones as $p)
    <article class="tarjeta">
        <h2><a href="{{ route('ofertas.show', $p->oferta) }}">{{ $p->oferta->titulo }}</a> <span class="etiqueta {{ $p->estado }}">{{ $p->estado }}</span></h2>
        <p class="texto">{{ $p->mensaje }}</p>
        @if ($p->estado === 'aceptada')
            <p>Contacta al contratista: <strong>{{ $p->oferta->contratista->telefono }}</strong></p>
        @endif
        <div class="acciones">
            @if ($p->estado === 'pendiente')<a class="boton" href="{{ route('postulaciones.edit', $p) }}">Editar</a>@endif
            <form method="POST" action="{{ route('postulaciones.destroy', $p) }}" onsubmit="return confirm('¿Retirar la postulación?')">
                @csrf @method('DELETE')<button class="peligro">Retirar</button>
            </form>
        </div>
    </article>
@empty
    <p>Todavía no postulaste. <a href="{{ route('ofertas.index') }}">Ver ofertas</a>.</p>
@endforelse
@endsection
