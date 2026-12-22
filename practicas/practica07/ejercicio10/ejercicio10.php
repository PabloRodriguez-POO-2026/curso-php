<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Método de la petición</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <div class="caja">
        <h3 class="titulo">¿Cómo ha llegado la petición?</h3>

        <form action="ejercicio10.php" method="post">
            <div class="campo">
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre"
                    required>
            </div>
            <button type="submit" name="enviar" class="boton">Saludar</button>
        </form>
    </div>

    <p class="aviso">
        <?php
        // Aquí PHP nos chiva el método de esta petición
        $metodo = $_SERVER['REQUEST_METHOD'];
        echo "Método de esta petición: <strong>$metodo</strong>";
        ?>
    </p>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nombre = htmlspecialchars($_POST['nombre']);
        echo "<p class=\"resultado\">Hola, <strong>$nombre</strong></p>";
    }
    ?>

</body>

</html>