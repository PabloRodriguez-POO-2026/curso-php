<?php /* AQUÍ VA VUESTRO PHP 1 */ include 'config.php'; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Horario</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <?php /* AQUÍ VA VUESTRO PHP 2 */ include 'config.php';
    include 'cabecera.php'; ?>
    <div class="contenido">
        <h3 class="titulo">Horario</h3>
        <p><?php /* AQUÍ VA VUESTRO PHP 3 */ echo $horario; ?></p>
    </div>
    <div class="pie">© ALPE Formación · Santander</div>

</body>

</html>