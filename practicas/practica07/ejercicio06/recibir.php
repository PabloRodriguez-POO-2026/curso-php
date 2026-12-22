<?php

$alumno = $_POST['nombre'];
$nota1 = $_POST['nota1'];
$nota2 = $_POST['nota2'];
$nota3 = $_POST['nota3'];

$media = number_format(($nota1 + $nota2 + $nota3) / 3, 2, ',', '.');

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recibir</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <div class="caja">
        <h2>Nota final de todos los exmanenes y la media</h2>
        <p class="resultado">El alumno <?php echo $alumno; ?></p>
        <p class="resultado">Con notas: <?php echo $nota1; ?> · <?php echo $nota2; ?> · <?php echo $nota3; ?> → Media: <?php echo $media; ?></p>
    </div>
</body>

</html>