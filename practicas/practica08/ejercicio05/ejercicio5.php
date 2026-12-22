<?php /* AQUÍ VA VUESTRO PHP 1 */ include 'config.php'; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Configuración</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <div class="cabecera">
        <h1><?php /* AQUÍ VA VUESTRO PHP 2 */ echo $academia; ?></h1>
    </div>
    <div class="contenido">
        <h3 class="titulo"><?php /* AQUÍ VA VUESTRO PHP 3 */ echo $curso; ?></h3>
        <p>Imparte <?php /* AQUÍ VA VUESTRO PHP 4 */ echo $profesor; ?>.</p>
    </div>

</body>

</html>