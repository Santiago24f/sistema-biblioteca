<!DOCTYPE html>
<html>
<head>
    <title>Editar Libro</title>
</head>
<body>

<h1>Editar Libro</h1>

<form action="/libros/{{ $libro->id }}" method="POST">

    @csrf

    @method('PUT')

    <input type="text" name="titulo" value="{{ $libro->titulo }}">

    <br><br>

    <input type="text" name="autor" value="{{ $libro->autor }}">

    <br><br>

    <input type="text" name="categoria" value="{{ $libro->categoria }}">

    <br><br>

    <input type="number" name="stock" value="{{ $libro->stock }}">

    <br><br>

    <textarea name="descripcion">{{ $libro->descripcion }}</textarea>

    <br><br>

    <button type="submit">
        Actualizar
    </button>

</form>

</body>
</html>