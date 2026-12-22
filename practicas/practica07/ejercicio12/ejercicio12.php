<?php
$mensaje = "";
$color = "#167D57";

if (!empty($_GET)) {
    $n = $_GET["numero"];
    $color = "#C2410C";
    $mensaje = "Por GET: el doble de $n es " . ($n * 2);
} elseif (!empty($_POST)) {
    $n = $_POST["numero"];
    $mensaje = "Por POST: la mitad de $n es " . ($n / 2);
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>El doble y la mitad</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <div class="caja">
        <h3 class="titulo">El doble (GET)</h3>

        <form action="ejercicio12.php" method="get">
            <div class="campo">
                <label for="numero">Número</label>
                <input type="number" id="numero" name="numero"
                    step="any" required>
            </div>
            <button type="submit" class="boton">Calcular el doble</button>
        </form>
    </div>

    <div class="caja">
        <h3 class="titulo">La mitad (POST)</h3>

        <form action="ejercicio12.php" method="post">
            <div class="campo">
                <label for="numero2">Número</label>
                <input type="number" id="numero2" name="numero"
                    step="any" required>
            </div>
            <button type="submit" class="boton">Calcular la mitad</button>
        </form>
    </div>

    <?php echo "<p class=\"resultado\" style=\"border-left-color: $color;background-color: $color;\">$mensaje</p>"; ?>

</body>

</html>