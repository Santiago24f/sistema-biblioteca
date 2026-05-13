<?php

namespace App\Http\Controllers;

use App\Models\Prestamo;
use App\Models\Libro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PrestamoController extends Controller
{
    public function index()
    {
        $prestamos = Prestamo::with('libro', 'user')->get();

        return view('prestamos.index', compact('prestamos'));
    }

    public function create()
    {
        $libros = Libro::all();

        return view('prestamos.create', compact('libros'));
    }

    public function store(Request $request)
    {
        $libro = Libro::find($request->libro_id);

        if($libro->stock <= 0)
        {
            return redirect('/prestamos')
                   ->with('error', 'No hay stock disponible');
        }

        Prestamo::create([

            'user_id' => Auth::id(),

            'libro_id' => $request->libro_id,

            'fecha_prestamo' => now(),

            'estado' => 'prestado'

        ]);

        $libro->stock = $libro->stock - 1;

        $libro->save();

        return redirect('/prestamos')
               ->with('success', 'Prestamo realizado');
    }

    public function devolver($id)
    {
        $prestamo = Prestamo::find($id);

        $prestamo->estado = 'devuelto';

        $prestamo->save();

        $libro = Libro::find($prestamo->libro_id);

        $libro->stock = $libro->stock + 1;

        $libro->save();

        return redirect('/prestamos')
               ->with('success', 'Libro devuelto');
    }
}