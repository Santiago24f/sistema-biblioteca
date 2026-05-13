<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\PrestamoController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {

    $totalLibros = \App\Models\Libro::count();

    $totalPrestamos = \App\Models\Prestamo::count();

    $totalUsuarios = \App\Models\User::count();

    return view('dashboard', compact(

        'totalLibros',
        'totalPrestamos',
        'totalUsuarios'

    ));

})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('libros', LibroController::class);

    Route::resource('prestamos', PrestamoController::class);

    Route::get('/devolver/{id}', [PrestamoController::class, 'devolver']);
});

require __DIR__.'/auth.php';