<?php /* AQUÍ VA VUESTRO PHP 1 */
require_once __DIR__ . '/partes/config.php';
$titulo = "Inicio";
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title><?php echo $titulo; ?></title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <?php /* AQUÍ VA VUESTRO PHP 2 */ include __DIR__ . '/partes/cabecera.php'; ?>
    <?php /* AQUÍ VA VUESTRO PHP 3 */ include __DIR__ . '/partes/menu.php'; ?>
    <div class="contenido">
        <h3 class="titulo">Inicio</h3>
        <p>Bienvenidos a la academia.</p>
    </div>
    <?php /* AQUÍ VA VUESTRO PHP 4 */ include __DIR__ . '/partes/pie.php'; ?>

</body>

</html>