@extends('layouts.app')

@section('title', 'Cursos create')

@section('content')
    <h1>en esta pagina podras crear un curso</h1>

    <form action="{{ route('cursos.store') }}" method="POST">

        @csrf

        <label>
            Nombre:
            <br>
            <input type="text" name="name" value="{{old('name')}}">
        </label>

        @error('name')
        <br>
            <span>{{ $message }}</span>
            <br>
        @enderror

        <br>
        <label>
            Descripcion:
            <br>
            <textarea name="descripcion" rows="5">{{old('descripcion')}}</textarea>
        </label>
        
        @error('descripcion')
        <br>
            <span>{{ $message }}</span>
            <br>
        @enderror

        <br>
        <label>
            Categoria:
            <br>
            <select name="categoria" required>
                <option value="">Selecciona una categoría</option>
                @foreach($categorias as $categoria)
                    <option value="{{ $categoria->name }}" {{ old('categoria') == $categoria->name ? 'selected' : '' }}>
                        {{ $categoria->name }}
                    </option>
                @endforeach
            </select>
        </label>
        
        @error('categoria')
        <br>
            <span>{{ $message }}</span>
            <br>
        @enderror

        <br>
        <button type="submit">Enviar Formulario</button>
    </form>
@endsection
