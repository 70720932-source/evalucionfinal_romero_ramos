@extends('layouts.app')
@section('titulo', 'Crear cuenta')
@section('contenido')
<form class="tarjeta estrecha" method="POST" action="{{ route('registro') }}">
    @csrf
    <h1>Crear cuenta</h1>
    <label>Quiero
        <select name="rol">
            <option value="trabajador" @selected(old('rol') === 'trabajador')>Buscar trabajo (trabajador)</option>
            <option value="contratista" @selected(old('rol') === 'contratista')>Ofrecer trabajo (contratista)</option>
        </select>
    </label>
    <label>Nombre completo <input name="name" value="{{ old('name') }}" required></label>
    <label>Correo <input type="email" name="email" value="{{ old('email') }}" required></label>
    <label>Celular <input name="telefono" value="{{ old('telefono') }}" inputmode="numeric" maxlength="9" required></label>
    <label>Contraseña (mínimo 8) <input type="password" name="password" required></label>
    <label>Repite la contraseña <input type="password" name="password_confirmation" required></label>
    <button>Registrarme</button>
</form>
@endsection
