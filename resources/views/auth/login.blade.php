@extends('layouts.app')

@section('title', 'Login')

@section('content')
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    
    <h1>Iniciar sesión</h1>

    <form method="POST" action="{{ route('login.store') }}">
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

    <br>
    <p>¿No tienes una cuenta? <a href="{{ route('register') }}">Regístrate aquí</a></p>
@endsection


