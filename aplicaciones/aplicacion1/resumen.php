<?php
$nombre = $_POST['nombre'];
$email = $_POST['email'];
$telefono = $_POST['telefono'];
$fecha = $_POST['fecha'];
$hora = $_POST['hora'];
$comensales = $_POST['comensales'];
$zona = $_POST['zona'];
$observaciones = $_POST['observaciones'];
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resumen</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <div class="comprobante">
        <h2>¡Gracias por tu reserva, <?php echo $nombre; ?>!</h2>

        <div class="bloque">
            <h3>Datos de la reserva</h3>
            <p><strong>Fecha:</strong> <?php echo $fecha; ?></p>
            <p><strong>Hora:</strong> <?php echo $hora; ?></p>
            <p><strong>Comensales:</strong> <?php echo $comensales; ?></p>
            <p><strong>Zona:</strong> <?php echo $zona; ?></p>
        </div>

        <div class="bloque">
            <h3>Datos de contacto</h3>
            <p><strong>Nombre:</strong> <?php echo $nombre; ?></p>
            <p><strong>Correo:</strong> <?php echo $email; ?></p>
            <p><strong>Teléfono:</strong> <?php echo $telefono; ?></p>
        </div>

        <div class="bloque">
            <h3>Peticiones especiales y alergias</h3>
            <p><?php echo $observaciones; ?></p>
        </div>

        <a href="index.html">← Hacer otra reserva</a>
    </div>
</body>

</html>