@extends('layouts.app')
@section('titulo', 'Mis ofertas')
@section('contenido')
<h1>Mis ofertas</h1>
@forelse ($ofertas as $oferta)
    <article class="tarjeta">
        <h2><a href="{{ route('ofertas.show', $oferta) }}">{{ $oferta->titulo }}</a></h2>
        <p class="meta">{{ ucfirst($oferta->estado) }} · {{ $oferta->postulaciones_count }} postulante(s)</p>
    </article>
@empty
    <p>Aún no publicaste ofertas. <a href="{{ route('ofertas.create') }}">Publica la primera</a>.</p>
@endforelse
@endsection
