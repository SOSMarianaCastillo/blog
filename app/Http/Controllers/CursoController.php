<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCurso;
use Illuminate\Http\Request;
use App\Models\Curso;
use App\Models\Categoria;

class CursoController extends Controller
{

   public function welcome()
   {
      return view('cursos.welcome');
   }

   public function index()
   {

      $cursos = Curso::orderBy('id', 'desc')->paginate();

      return view('cursos.index', compact('cursos'));
   }

   public function create()
   {
      $categorias = Categoria::all();
      return view('cursos.create', compact('categorias'));
   }

   public function store(StoreCurso $request)
   {

      $curso = Curso::create($request->all());

      return redirect()->route('cursos.show', $curso);
   }

   public function show(Curso $curso)
   {

      return view('cursos.show', compact('curso'));
   }

   public function edit(Curso $curso)
   {
      $categorias = Categoria::all();
      return view('cursos.edit', compact('curso', 'categorias'));
   }
   public function update(Request $request, Curso $curso)
   {
      $curso->update($request->all());
             
      return redirect()->route('cursos.show', $curso);
   }

   public function destroy(Curso $curso){
      $curso->delete();

      return redirect()->route('cursos.index');

   }
   }
