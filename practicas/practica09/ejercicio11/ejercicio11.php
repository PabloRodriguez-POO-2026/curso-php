<?php
require_once __DIR__ . '/partes/config.php';
require __DIR__ . '/partes/logica.php';
$titulo = "Buscador";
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
    <?php require __DIR__ . '/partes/cabecera.php'; ?>
    <?php require __DIR__ . '/partes/menu.php'; ?>
    <div class="contenido">
        <?php require __DIR__ . '/partes/formulario.php'; ?>
        <?php if ($enviado): ?>
            <?php require __DIR__ . '/partes/resultado.php'; ?>
        <?php endif; ?>
    </div>
    <?php require __DIR__ . '/partes/pie.php'; ?>
</body>

</html>