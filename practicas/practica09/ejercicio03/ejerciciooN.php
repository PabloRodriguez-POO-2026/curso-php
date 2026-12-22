<?php require 'logica.php'; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Rectángulo</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <div class="caja">
        <h3 class="titulo">Calculadora de rectángulos</h3>

        <?php include 'formulario.php'; ?>
        <?php
        if ($enviado == 'POST') {
            include 'resultado.php';
        }
        ?>
    </div>

</body>

</html>