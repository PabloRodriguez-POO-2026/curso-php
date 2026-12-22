<?php
require_once __DIR__ . '/partes/config.php';
require __DIR__ . '/partes/logica.php';
$titulo = "Presupuesto";
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title><?php echo $titulo; ?></title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <?php include __DIR__ . '/partes/cabecera.php'; ?>
    <?php include __DIR__ . '/partes/menu.php'; ?>
    <div class="contenido">
        <div class="caja">
            <h3 class="titulo">Presupuesto de un taller</h3>

            <?php include __DIR__ . '/partes/formulario.php'; ?>
            <?php
            if ($enviado) {
                include __DIR__ . '/partes/resultado.php';
            }
            ?>
        </div>
    </div>
    <?php include __DIR__ . '/partes/pie.php'; ?>

</body>

</html>