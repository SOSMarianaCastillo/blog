@extends('layouts.plantilla')

@section('title','Cursos')
   
@section('content')
<h1>bienvenido a la pagina cursos</h1>
<a href="{{route('cursos.create')}}">crear curso</a>
<ul>
    @foreach ($cursos as $curso)
        <li>
            <a href="{{route('cursos.show',$curso)}}">{{$curso->name}}</a>
        </li>
    @endforeach
</ul>

{{$cursos->links()}}
@endsection

