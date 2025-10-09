@extends('layouts.app')

@section('title', 'Registro')

@section('content')
    <h1>Registrarse</h1>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <label>
            Nombre
            <br>
            <input type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
        </label>
        @error('name')
            <div>{{ $message }}</div>
        @enderror

        <br><br>
        <label>
            Correo electrónico
            <br>
            <input type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
        </label>
        @error('email')
            <div>{{ $message }}</div>
        @enderror

        <br><br>
        <label>
            Contraseña
            <br>
            <input type="password" name="password" required autocomplete="new-password">
        </label>
        @error('password')
            <div>{{ $message }}</div>
        @enderror

        <br><br>
        <label>
            Confirmar contraseña
            <br>
            <input type="password" name="password_confirmation" required autocomplete="new-password">
        </label>

        <br><br>
        <button type="submit">Registrarse</button>
    </form>

    <br>
    <p>¿Ya tienes una cuenta? <a href="{{ route('login') }}">Inicia sesión aquí</a></p>
@endsection
