<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LibroController extends Controller
{
    public function index()
    {
        $libros = Libro::all();

        return view('libros.index', compact('libros'));
    }

    public function create()
{
    if(Auth::user()->role != 'admin')
    {
        return redirect('/libros');
    }

    return view('libros.create');
}

    public function store(Request $request)
    {
        $request->validate([

    'titulo' => 'required',

    'autor' => 'required',

    'categoria' => 'required',

    'stock' => 'required'

]);
        Libro::create([

            'titulo' => $request->titulo,

            'autor' => $request->autor,

            'categoria' => $request->categoria,

            'stock' => $request->stock,

            'descripcion' => $request->descripcion

        ]);

        return redirect('/libros');
    }

    public function destroy($id)
    {
        $libro = Libro::find($id);

        $libro->delete();

        return redirect('/libros');
    }
    public function edit($id)
    {
    $libro = Libro::find($id);

    return view('libros.edit', compact('libro'));
    }
     public function update(Request $request, $id)
    {
    $libro = Libro::find($id);

    $libro->update([

        'titulo' => $request->titulo,

        'autor' => $request->autor,

        'categoria' => $request->categoria,

        'stock' => $request->stock,

        'descripcion' => $request->descripcion

    ]);

    return redirect('/libros');
    }
}