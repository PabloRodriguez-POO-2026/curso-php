<?php
require 'logica.php';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Notas</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <div class="caja">
        <h3 class="titulo">Boletín de notas</h3>

        <?php include 'formulario.php'; ?>
        <?php
        if ($enviado && $error === "") {
            include 'resultado.php';
        }
        ?>
    </div>

</body>

</html>