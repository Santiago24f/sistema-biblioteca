<!DOCTYPE html>
<html>

<head>

    <title>Biblioteca</title>

    <style>

        body{
            font-family: Arial;
            background:#f4f4f4;
            padding:40px;
        }

        .card{
            background:white;
            padding:20px;
            margin-bottom:20px;
            border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }

        .btn{
            background:#2563eb;
            color:white;
            padding:10px 15px;
            text-decoration:none;
            border:none;
            border-radius:5px;
            cursor:pointer;
            display:inline-block;
            margin-top:10px;
        }

        .delete{
            background:red;
        }

    </style>

</head>

<body>

<h1>Sistema Biblioteca</h1>

@if(auth()->user()->role == 'admin')

<a href="/libros/create" class="btn">
    Agregar Libro
</a>

@endif

<a href="/prestamos" class="btn">
    Ver Prestamos
</a>

<br><br>

@foreach($libros as $libro)

<div class="card">

    <h2>{{ $libro->titulo }}</h2>

    <p>
        <strong>Autor:</strong>
        {{ $libro->autor }}
    </p>

    <p>
        <strong>Categoria:</strong>
        {{ $libro->categoria }}
    </p>

    <p>
        <strong>Stock:</strong>
        {{ $libro->stock }}
    </p>

    <p>
        {{ $libro->descripcion }}
    </p>

    @if(auth()->user()->role == 'admin')

<a href="/libros/{{ $libro->id }}/edit" class="btn">
    Editar
</a>

<form action="/libros/{{ $libro->id }}" method="POST">

    @csrf

    @method('DELETE')

    <button type="submit" class="btn delete">
        Eliminar
    </button>

</form>

@endif

</body>

</html>