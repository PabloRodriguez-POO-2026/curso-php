<?php
//recibimos los datos del formulario
$base = htmlspecialchars($_GET['base']);
$altura = htmlspecialchars($_GET['altura']);

//calculamos el area
$area = $base * $altura;

//calculamos el perimetro
$perimetro = 2 * ($base + $altura);

//mostramos los resultados
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <h1>Resultados</h1>
    <div class="caja">
        <p class='resultado'>la base es: <?php echo $base; ?> cm</p>
        <p class='resultado'>la altura es: <?php echo $altura; ?> cm</p>

        <p class='aviso'>El area es: <?php echo $area; ?> cm²</p>
        <p class='aviso'>El perimetro es: <?php echo $perimetro; ?> cm</p>
    </div>
</body>

</html>