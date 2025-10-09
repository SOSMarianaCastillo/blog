@extends('layouts.app')

@section('title', 'Bienvenido a Cursos')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h1 class="text-center mb-0">Bienvenido a la página de Cursos</h1>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h3>🎓 Nuestra Plataforma Educativa</h3>
                            <p class="lead">Explora una amplia variedad de cursos diseñados para impulsar tu carrera profesional.</p>
                            <p>Desde programación web hasta diseño UI/UX, tenemos el curso perfecto para ti.</p>
                        </div>
                        <div class="col-md-6">
                            <h3>✨ Características</h3>
                            <ul class="list-unstyled">
                                <li>📚 Cursos actualizados</li>
                                <li>👨‍🏫 Instructores expertos</li>
                                <li>💻 Contenido práctico</li>
                                <li>📜 Certificaciones</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="text-center mt-4">
                        <a href="{{ route('cursos.index') }}" class="btn btn-primary btn-lg">
                            Ver Todos los Cursos
                        </a>
                        <a href="{{ route('cursos.create') }}" class="btn btn-success btn-lg ms-2">
                            Crear Nuevo Curso
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
