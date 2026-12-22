<?php

$nombre = htmlspecialchars($_POST['nombre'] ?? '');

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <h1>Saludo</h1>
    <div class="caja">
        <h2>Introduce tu nombre</h2>
        <form action="formulario.php" method="post">
            <div class="campo">
                <label for="nombre">Nombre:</label>
                <input type="text" name="nombre" id="nombre">
            </div>
            <div class="campo">
                <input class="boton" type="submit" value="Enviar" name="enviar">
            </div>
        </form>
    </div>
    <?php
    if (isset($_POST['enviar'])) {
        $nombre = htmlspecialchars($_POST['nombre'] ?? '');
    ?>
        <div class="caja">
            <h2>Datos introducidos</h2>
            <p class="resultado">Hola, <?php echo $nombre; ?></p>
        </div>
    <?php
    }
    ?>
</body>

</html>