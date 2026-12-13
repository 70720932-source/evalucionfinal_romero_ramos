@extends('layouts.app')
@section('titulo', 'Editar postulación')
@section('contenido')
<form class="tarjeta estrecha" method="POST" action="{{ route('postulaciones.update', $postulacion) }}">
    @csrf @method('PUT')
    <h1>Editar postulación</h1>
    <label>Mensaje <textarea name="mensaje" rows="5" maxlength="1000" required>{{ old('mensaje', $postulacion->mensaje) }}</textarea></label>
    <button>Guardar cambios</button>
</form>
@endsection
