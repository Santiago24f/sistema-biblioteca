<!DOCTYPE html>
<html>

<head>

    <title>Prestamos</title>

    <style>

        body{
            font-family:Arial;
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
            border-radius:5px;
        }

        .success{
            background:green;
            color:white;
            padding:10px;
        }

        .error{
            background:red;
            color:white;
            padding:10px;
        }

    </style>

</head>

<body>

<h1>Lista de Prestamos</h1>

@if(session('success'))

    <p class="success">
        {{ session('success') }}
    </p>

@endif

@if(session('error'))

    <p class="error">
        {{ session('error') }}
    </p>

@endif

<a href="/prestamos/create" class="btn">
    Solicitar Prestamo
</a>

<br><br>

@foreach($prestamos as $prestamo)

<div class="card">

    <h2>
        {{ $prestamo->libro->titulo }}
    </h2>

    <p>
        Usuario:
        {{ $prestamo->user->name }}
    </p>

    <p>
        Estado:
        {{ $prestamo->estado }}
    </p>

    <p>
        Fecha:
        {{ $prestamo->fecha_prestamo }}
    </p>

    @if($prestamo->estado == 'prestado')

        <a href="/devolver/{{ $prestamo->id }}" class="btn">
            Devolver Libro
        </a>

    @endif

</div>

@endforeach

</body>

</html>