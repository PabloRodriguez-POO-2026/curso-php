<?php require 'logica.php'; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Tres partes</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <div class="caja">
        <h3 class="titulo">Saludo en tres partes</h3>

        <?php include 'formulario.php'; ?>
        <?php if ($enviado) {
            include 'resultado.php';
        } ?>
    </div>

</body>

</html>