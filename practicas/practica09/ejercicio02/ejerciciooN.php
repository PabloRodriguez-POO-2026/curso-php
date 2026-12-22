<?php
require 'logica.php';

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <?php include 'formulario.php'; ?>
    <div class="contenedor">

        <?php
        // si se envio el formulario, mostrarlo 
        if ($_POST) {
            include 'resultado.php';
        }
        ?>
    </div>
</body>

</html>