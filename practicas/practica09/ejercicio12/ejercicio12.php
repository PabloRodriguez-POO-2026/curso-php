<?php
require_once 'partes/logica.php';
include 'partes/config.php';
$titulo = "Conversor de Moneda";
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo; ?></title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <?php
    include 'partes/cabecera.php';
    include 'partes/menu.php';
    ?>
    <form action="ejercicio12.php" method="post">
        <label for="euros">Euros:</label>
        <input type="number" name="euros" id="euros">
        <input type="submit" value="Convertir">
    </form>
    <?php
    if ($enviado) {
        include 'partes/resultado.php';
    }
    include 'partes/pie.php';
    ?>
</body>

</html>