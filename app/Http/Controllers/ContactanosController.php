<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\ContactanosMailable;
use Illuminate\Support\Facades\Mail;


class ContactanosController extends Controller
{
    public function index(){
return view('contactanos.index');
    }

    public function store(Request $request){

         $request->validate([
        'name' => 'required',
        'correo' => 'required|email',
        'mensaje' => 'required|string',

         ]);

         Mail::to('castillorodriguezmariana2@gmail.com')
->send(new ContactanosMailable($request->all()));

session()->flash('info','Mensaje enviado');
      return redirect()->route('contactanos.index');
    }
}

