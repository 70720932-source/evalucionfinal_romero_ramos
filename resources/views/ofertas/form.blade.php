@extends('layouts.app')
@section('titulo', $oferta->exists ? 'Editar oferta' : 'Publicar oferta')
@section('contenido')
<form class="tarjeta estrecha" method="POST" action="{{ $oferta->exists ? route('ofertas.update', $oferta) : route('ofertas.store') }}">
    @csrf
    @if ($oferta->exists) @method('PUT') @endif
    <h1>{{ $oferta->exists ? 'Editar oferta' : 'Publicar oferta' }}</h1>
    <label>Título <input name="titulo" value="{{ old('titulo', $oferta->titulo) }}" maxlength="120" required></label>
    <label>Descripción <textarea name="descripcion" rows="5" maxlength="2000" required>{{ old('descripcion', $oferta->descripcion) }}</textarea></label>
    <label>Categoría
        <select name="categoria">@foreach (App\Models\Oferta::CATEGORIAS as $c)<option @selected(old('categoria', $oferta->categoria) === $c)>{{ $c }}</option>@endforeach</select>
    </label>
    <label>Distrito
        <select name="distrito">@foreach (App\Models\Oferta::DISTRITOS as $d)<option @selected(old('distrito', $oferta->distrito) === $d)>{{ $d }}</option>@endforeach</select>
    </label>
    <label>Pago (S/) <input type="number" name="pago" step="0.01" min="1" value="{{ old('pago', $oferta->pago) }}" required></label>
    <label>Estado
        <select name="estado">
            <option value="abierta" @selected(old('estado', $oferta->estado) === 'abierta')>Abierta</option>
            <option value="cerrada" @selected(old('estado', $oferta->estado) === 'cerrada')>Cerrada</option>
        </select>
    </label>
    <button>Guardar</button>
</form>
@endsection
