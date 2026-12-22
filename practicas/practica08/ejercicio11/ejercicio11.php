<?php /* AQUÍ VA VUESTRO PHP 1 */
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

    <?php /* AQUÍ VA VUESTRO PHP 2 */ include 'cabecera.php'; ?>
    <div class="contenido">
        <h3 class="titulo">Inicio</h3>
        <p>Esta es la página de inicio.</p>
    </div>
    <?php /* AQUÍ VA VUESTRO PHP 3 */ include 'pie.php'; ?>

</body>

</html>