<?php require 'logica.php'; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Consejo por temperatura</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <div class="caja">
        <h3 class="titulo">Consejo por temperatura</h3>

        <?php include 'formulario.php'; ?>
        <?php
        if ($grados < 10) {
            include 'frio.php';
        } elseif ($grados >= 10 && $grados <= 25) {
            include 'templado.php';
        } else {
            include 'calor.php';
        }
        ?>
    </div>

</body>

</html>