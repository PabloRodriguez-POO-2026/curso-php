<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Dos veces con include_once</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <div class="contenido">
        <h3 class="titulo">Dos veces con include_once</h3>
        <?php include_once 'banner.php'; ?>
        <?php include_once 'banner.php'; ?>
    </div>

</body>

</html>