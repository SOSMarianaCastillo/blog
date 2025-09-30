@extends('layouts.plantilla')

@section('title', 'Login')

@section('content')
    <h1>Iniciar sesión</h1>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <label>
            Correo electrónico
            <br>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
        </label>
        @error('email')
            <div>{{ $message }}</div>
        @enderror

        <br>
        <label>
            Contraseña
            <br>
            <input type="password" name="password" required autocomplete="current-password">
        </label>
        @error('password')
            <div>{{ $message }}</div>
        @enderror

        <br>
        <label>
            <input type="checkbox" name="remember"> Recuérdame
        </label>

        <br><br>
        <button type="submit">Ingresar</button>
    </form>
@endsection


