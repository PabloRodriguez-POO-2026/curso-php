<?php /* AQUÍ VA VUESTRO PHP 1 */ $titulo = "Nosotros"; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title><?php echo $titulo; ?></title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <?php /* AQUÍ VA VUESTRO PHP 2 */ include 'cabecera.php'; ?>
    <div class="contenido">
        <h3 class="titulo">Nosotros</h3>
        <p>Esta es la página de la academia.</p>
    </div>
    <?php /* AQUÍ VA VUESTRO PHP 3 */ include 'pie.php'; ?>

</body>

</html>