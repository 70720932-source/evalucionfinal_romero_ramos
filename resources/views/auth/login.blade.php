@extends('layouts.app')
@section('titulo', 'Ingresar')
@section('contenido')
<form class="tarjeta estrecha" method="POST" action="{{ route('login') }}">
    @csrf
    <h1>Ingresar</h1>
    <label>Correo <input type="email" name="email" value="{{ old('email') }}" required></label>
    <label>Contraseña <input type="password" name="password" required></label>
    <button>Ingresar</button>
</form>
@endsection
