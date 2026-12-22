<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Descuento</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <h1>Calculadora de descuento</h1>
    <div class="caja">
        <h3 class="titulo">Precio con descuento</h3>

        <form action="formulario.php" method="post">
            <div class="campo">
                <label for="precio">Precio (€)</label>
                <input type="number" id="precio" name="precio"
                    step="any" required>
            </div>
            <div class="campo">
                <label for="descuento">Descuento (%)</label>
                <input type="number" id="descuento" name="descuento"
                    min="0" max="100" step="any" required>
            </div>
            <button type="submit" name="enviar" class="boton">Calcular</button>
        </form>
    </div>

    <?php
    if (isset($_POST['enviar'])) {
        $precio = $_POST['precio'];
        $descuento = $_POST['descuento'];
        $precioConDescuento = $precio - ($precio * $descuento / 100);
    ?>
        <p class='resultado'>Lo que te ahorras es: <?php echo number_format($precio * $descuento / 100, 2, ',', '.'); ?> €</p>
        <p class='resultado'>Lo que pagas es: <?php echo number_format($precioConDescuento, 2, ',', '.'); ?> €</p>
    <?php
    }
    ?>

</body>

</html>