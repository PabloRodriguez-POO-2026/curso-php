<?php
// Comprobamos si se ha enviado el formulario con un if utilizando isset que es una función que comprueba si la variable está definida
if (!isset($_POST["enviar"])) {
    header("Location: 08.php");
    exit();
}

$nombre = $_POST["nombre"];
$apellido = $_POST["apellido"];
$direccion = $_POST["direccion"];
$codigo_postal = $_POST['codigo_postal'];
$telefono = $_POST['telefono'];
$correo_electronico = $_POST['correo_electronico'];

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="09.css">
</head>

<body>
    <div class="card">
        <h1>Formulario completo</h1>
        <p class="subtitle">Información procesada desde el formulario 08.php</p>
        <ul class="data-list">
            <li>
                <span class="label">Nombre:</span>
                <span class="value"> <?php echo $nombre ?></span>
            </li>
            <li>
                <span class="label"> Apellido:</span>
                <span class="value"> <?php echo $apellido ?></span>
            </li>
            <li>
                <span class="label"> Direccion:</span>
                <span class="value"> <?php echo $direccion ?></span>
            </li>
            <li>
                <span class="label"> Codigo Postal:</span>
                <span class="value"> <?php echo $codigo_postal ?></span>
            </li>
            <li>
                <span class="label"> Telefono:</span>
                <span class="value"> <?php echo $telefono ?></span>
            </li>
            <li>
                <span class="label"> Correo Electronico:</span>
                <span class="value"> <?php echo $correo_electronico ?></span>
            </li>
            <li>
                <a href="08.php" class="btn-back">Volver al formulario</a>
            </li>
        </ul>
    </div>
</body>

</html>