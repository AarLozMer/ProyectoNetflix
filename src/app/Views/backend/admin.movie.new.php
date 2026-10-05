<html>
<head>
    <title>Insertar una nueva película</title>
</head>
<body>
    <main>
        <form method="post" action="/ver-pelicula" enctype="multipart/form-data">
            <label for="inputTitulo">TItulo de la pelicula</label><br>

            <input type="text" id="inputTitulo" name="titulo"><br>

            <label for="inputDuracion">Duración de la pelicula</label><br>
            <input type="number" id="inputDuracion" name="duracion"><br>

            <label for="inputDescripcion">Introduce la descripcion</label><br>
            <textarea id="inputDescripcion" name="descripcion" cols="20" rows="5"></textarea><br>
            <label for="inputPortada">Inserta la portada</label><br>
            <input type="file" id="inputPortada" name="portada"><br>
            <select id="optionCategoria" name="categoria">
                <option>Todos los publicos</option>
                <option>+12</option>
                <option>+18</option>
            </select><br>

            <input type="checkbox" id="inputGeneroComedia" name="genero[]">
            <label for="optionGeneroComedia">Comedia</label>

            <input type="checkbox" id="inputGeneroTerror" name="genero[]">
            <label for="optionGeneroTerror">Terror</label>

            <input type="checkbox" id="inputGeneroDrama" name="genero[]">
            <label for="optionGeneroDrama">Drama</label><br>

            <input type="submit" name="Enviar">
        </form>
    </main>
</body>
</html>
