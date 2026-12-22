<?php require 'logica.php'; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Dos resultados</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <div class="caja">
        <h3 class="titulo">¿Podéis inscribiros?</h3>

        <?php include 'formulario.php'; ?>
        <?php
        if ($enviado) {
            if ($mayor) {
                include 'mayor.php';
            } else {
                include 'menor.php';
            }
        }
        ?>
    </div>

</body>

</html>