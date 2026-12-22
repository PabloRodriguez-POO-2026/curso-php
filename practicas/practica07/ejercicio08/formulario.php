<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Conversor</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <h1>Conversor de euros a dólares</h1>
    <div class="caja">
        <h3 class="titulo">Conversor de euros a dólares</h3>

        <form action="formulario.php" method="post">
            <div class="campo">
                <label for="euros">Euros</label>
                <input type="number" id="euros" name="euros"
                    step="any" required>
            </div>
            <button type="submit" name="enviar" class="boton">Convertir</button>
        </form>
    </div>

    <?php
    $cambio = 1.08;
    if (isset($_POST['enviar'])) {
        $euros = $_POST['euros'];
        $dolares = number_format($euros * $cambio, 2, ',', '.');
    ?>
        <p class="resultado"><?php echo $euros; ?> euros son <?php echo $dolares; ?> dólares</p>
    <?php
    }
    ?>

</body>

</html>