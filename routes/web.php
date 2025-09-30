<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\ContactanosController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Aquí se registran las rutas web de la aplicación.
*/

// Root: redirige al login si no está autenticado
Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

// Cursos (CRUD básico) - protegido por auth, URL "asignaturas", nombres "cursos.*" y parámetro {curso}
Route::middleware('auth')->group(function () {
    Route::resource('asignaturas', CursoController::class)
        ->parameters(['asignaturas' => 'curso'])
        ->names('cursos');
});

// Página estÃ¡tica "nosotros" si existe la vista
Route::view('nosotros', 'nosotros')->name('nosotros');

// Contactanos
Route::get('contactanos', [ContactanosController::class, 'index'])->name('contactanos.index');
Route::post('contactanos', [ContactanosController::class, 'store'])->name('contactanos.store');

// Auth routes (si están presentes)
if (file_exists(__DIR__.'/auth.php')) {
    require __DIR__.'/auth.php';
}