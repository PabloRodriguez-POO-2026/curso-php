<?php
// recogemos de POST los datos del formulario
$nombre = htmlspecialchars($_POST['nombre']);
$edad = htmlspecialchars($_POST['edad']);
$curso = htmlspecialchars($_POST['curso']);

// mostramos los datos

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <div class="caja">
        <h1>Resultado</h1>
        <p class="resultado"><strong><?php echo $nombre; ?></strong> de <?php echo $edad; ?> años, se apunta al curso de <strong><?php echo $curso; ?></strong></p>
        <p class="aviso">Gracias por tu inscripción, los datos han viajado por el método POST</p>
    </div>
</body>

</html>