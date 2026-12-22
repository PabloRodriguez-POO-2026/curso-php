<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Include</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <?php /* AQUÍ VA VUESTRO PHP 1 */ ?>
    <?php include 'cabecera.php'; ?>
    <div class="contenido">
        <h3 class="titulo">Bienvenidos al curso de PHP</h3>
        <p>Esta parte está escrita en la propia página.</p>
    </div>
    <?php /* AQUÍ VA VUESTRO PHP 2 */ ?>
    <?php include 'pie.php'; ?>

</body>

</html>