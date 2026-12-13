@extends('layouts.app')
@section('contenido')
<h1>Encuentra trabajo en Huancayo</h1>
<form class="filtros" method="GET">
    <input name="q" value="{{ request('q') }}" placeholder="¿Qué trabajo buscas?">
    <select name="categoria">
        <option value="">Todas las categorías</option>
        @foreach (App\Models\Oferta::CATEGORIAS as $c)<option @selected(request('categoria') === $c)>{{ $c }}</option>@endforeach
    </select>
    <select name="distrito">
        <option value="">Todos los distritos</option>
        @foreach (App\Models\Oferta::DISTRITOS as $d)<option @selected(request('distrito') === $d)>{{ $d }}</option>@endforeach
    </select>
    <button>Buscar</button>
</form>
<div class="rejilla">
    @forelse ($ofertas as $oferta)
        <article class="tarjeta">
            <h2>{{ $oferta->titulo }}</h2>
            <p class="meta">{{ $oferta->categoria }} · {{ $oferta->distrito }}</p>
            <p class="pago">S/ {{ number_format($oferta->pago, 2) }}</p>
            <a class="boton" href="{{ route('ofertas.show', $oferta) }}">Ver oferta</a>
        </article>
    @empty
        <p>No hay ofertas con esos filtros.</p>
    @endforelse
</div>
<p class="paginas">
    @if ($ofertas->previousPageUrl())<a href="{{ $ofertas->previousPageUrl() }}">« Anterior</a>@endif
    @if ($ofertas->nextPageUrl())<a href="{{ $ofertas->nextPageUrl() }}">Siguiente »</a>@endif
</p>
@endsection
