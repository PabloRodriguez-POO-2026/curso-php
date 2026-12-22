<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Subcarpeta</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <?php /* AQUÍ VA VUESTRO PHP 1 */ include __DIR__ . '/partes/cabecera.php'; ?>
    <div class="contenido">
        <h3 class="titulo">Partes en una subcarpeta</h3>
        <p class="aviso">
            Vive en: <?php /* AQUÍ VA VUESTRO PHP 2 */ echo __DIR__; ?>
        </p>
    </div>
    <?php /* AQUÍ VA VUESTRO PHP 3 */ include __DIR__ . '/partes/pie.php'; ?>

</body>

</html>