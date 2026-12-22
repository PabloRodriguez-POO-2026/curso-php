<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>require con un fichero que no existe</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <div class="contenido">
        <h3 class="titulo">require con un fichero que no existe</h3>
        <p>Esta línea está antes.</p>
        <?php require 'fichero_que_no_existe.php'; ?>
        <p>Esta línea está después.</p>
    </div>

</body>

</html>