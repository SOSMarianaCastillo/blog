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

// Root: redirige según estado de autenticación
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('cursos.welcome');
    }
    return redirect()->route('login');
})->name('home');

// Cursos (CRUD básico) - protegido por auth, URL "asignaturas", nombres "cursos.*" y parámetro {curso}
Route::middleware('auth')->group(function () {
    Route::get('cursos', [CursoController::class, 'welcome'])->name('cursos.welcome');
    Route::get('cursos/lista', [CursoController::class, 'index'])->name('cursos.index');
    Route::resource('asignaturas', CursoController::class)
        ->parameters(['asignaturas' => 'curso'])
        ->names('cursos')
        ->except(['index']);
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