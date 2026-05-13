<!DOCTYPE html>
<html>
<head>
    <title>Crear Libro</title>
</head>
<body>

<h1>Crear Libro</h1>

<form action="/libros" method="POST">

    @csrf

    <input type="text" name="titulo" placeholder="Titulo">

    <br><br>

    <input type="text" name="autor" placeholder="Autor">

    <br><br>

    <input type="text" name="categoria" placeholder="Categoria">

    <br><br>

    <input type="number" name="stock" placeholder="Stock">

    <br><br>

    <textarea name="descripcion" placeholder="Descripcion"></textarea>

    <br><br>

    <button type="submit">
        Guardar
    </button>

</form>

</body>
</html>