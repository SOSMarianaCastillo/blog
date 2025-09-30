@extends('layouts.plantilla')

@section('title', 'Curso' . 'Contactanos')

@section('content')
    <h1>Dejanos tu mensaje</h1>

    <form action="{{ route('contactanos.store') }}" method="POST">

        @csrf

        <label>
            Nombre:
            <br>
            <input type="text"name="name" value="{{ old('name')}}">
        </label>
        <br>
        @error('name')
            <p><strong>{{ $message }}</strong></p>
            <br>
        @enderror
        <label>
            Correo:
            <br>
            <input type="text"name="correo" value="{{ old('correo') }}">
        </label>
        <br>
        @error('correo')
            <p><strong>{{ $message }}</strong></p>
            <br>
        @enderror
        Mensaje:
        <br>
        <textarea name="mensaje"rows="4" value="{{ old('mensaje') }}">
            </textarea>
        <br>
        @error('mensaje')
            <p><strong>{{ $message }}</strong></p>
            <br>
        @enderror
        <button type="submit">
            Enviar mensaje
        </button>
        </label>
    </form>
    @if (session('info'))
        <script>
            alert("{{ session('info') }}");
        </script>
    @endif
@endsection
