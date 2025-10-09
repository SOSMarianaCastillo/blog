@extends('layouts.app')

@section('title', 'Cursos edit')

@section('content')
    <h1>en esta pagina podras editar un curso</h1>

    <form action="{{ route('cursos.update', $curso) }}" method="POST">

        @csrf

        @method('put')
        <label>
            Nombre:
            <br>
            <input type="text" name="name" value="{{ $curso->name }}">
        </label>


        <br>
        <label>
            Descripcion:
            <br>
            <textarea name="descripcion" rows="5">{{ $curso->descripcion }}
</textarea>
        </label>
        <br>
        <label>
            Categoria:
            <br>
            <select name="categoria" required>
                <option value="">Selecciona una categoría</option>
                @foreach($categorias as $categoria)
                    <option value="{{ $categoria->name }}" {{ $curso->categoria == $categoria->name ? 'selected' : '' }}>
                        {{ $categoria->name }}
                    </option>
                @endforeach
            </select>
        </label>
        <br>
        <button type="submit">Actualizar Formulario</button>
    </form>
@endsection
