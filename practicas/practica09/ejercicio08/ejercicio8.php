<?php require 'logica.php'; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Calificación</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <div class="caja">
        <h3 class="titulo">Calificación</h3>

        <?php include 'formulario.php'; ?>
        <?php
        if ($enviado) {
            if ($aprobado) {
                include 'aprobado.php';
            } else {
                include 'suspenso.php';
            }
        }
        ?>
    </div>

</body>

</html>