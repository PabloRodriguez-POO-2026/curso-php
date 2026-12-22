<?php
include 'logica.php';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 05</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <div class="caja">
        <h3 class="titulo">Precio con descuento</h3>

        <?php
        include 'formulario.php';

        if ($enviado && $error === "") {
            include 'resultado.php';
        }
        ?>
    </div>
</body>

</html>