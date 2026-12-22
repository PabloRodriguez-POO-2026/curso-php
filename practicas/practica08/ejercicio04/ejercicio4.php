<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>include con un fichero que no existe</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <div class="contenido">
        <h3 class="titulo">include con un fichero que no existe</h3>
        <p>Esta línea está antes.</p>
        <?php include 'fichero_que_no_existe.php'; ?>
        <p>Esta línea está después.</p>
    </div>

</body>

</html>