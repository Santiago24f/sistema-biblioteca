<!DOCTYPE html>
<html>
<head>
    <title>Solicitar Prestamo</title>
</head>
<body>

<h1>Solicitar Prestamo</h1>

<form action="/prestamos" method="POST">

    @csrf

    <select name="libro_id">

        @foreach($libros as $libro)

            <option value="{{ $libro->id }}">
                {{ $libro->titulo }}
            </option>

        @endforeach

    </select>

    <br><br>

    <button type="submit">
        Solicitar
    </button>

</form>

</body>
</html>