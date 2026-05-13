<!DOCTYPE html>
<html>

<head>

    <title>Dashboard</title>

    <style>

        body{
            font-family:Arial;
            background:#f4f4f4;
            padding:40px;
        }

        .container{
            max-width:900px;
            margin:auto;
        }

        .card{
            background:white;
            padding:30px;
            margin-bottom:20px;
            border-radius:15px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
            text-align:center;
        }

        .btn{
            display:block;
            background:#2563eb;
            color:white;
            padding:15px;
            text-decoration:none;
            border-radius:10px;
            margin-top:20px;
            font-size:18px;
        }

        .logout{
            background:red;
            border:none;
            width:100%;
            cursor:pointer;
        }

        h1{
            text-align:center;
        }

    </style>

</head>

<body>

<div class="container">

    <h1>Sistema Biblioteca</h1>

    <div class="card">

        <h2>
            Bienvenido {{ auth()->user()->name }}
        </h2>

    </div>

    <div class="card">

        <h2>Total Libros</h2>

        <h1>{{ $totalLibros }}</h1>

    </div>

    <div class="card">

        <h2>Total Prestamos</h2>

        <h1>{{ $totalPrestamos }}</h1>

    </div>

    <div class="card">

        <h2>Usuarios Registrados</h2>

        <h1>{{ $totalUsuarios }}</h1>

    </div>

    <a href="/libros" class="btn">
        Gestionar Libros
    </a>

    <a href="/prestamos" class="btn">
        Gestionar Prestamos
    </a>

    <form method="POST" action="{{ route('logout') }}">

        @csrf

        <button type="submit" class="btn logout">
            Cerrar Sesion
        </button>

    </form>

</div>

</body>

</html>