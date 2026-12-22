<!-- recibir.php con la estructura HTML base y dos huecos marcados (AQUÍ VA VUESTRO PHP 1 y AQUÍ VA VUESTRO PHP 2) dentro de <p class="resultado">.    -->
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recibir</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <p class="resultado">
        <?php
        // AQUÍ VA VUESTRO PHP 1
        echo htmlspecialchars("Producto: " . $_GET['producto']);
        echo " - Unidades: " . $_GET['unidades'];
        echo " - Precio: " . $_GET['precio'];
        ?>
    </p>
    <p class="aviso">
        <?php
        // AQUÍ VA VUESTRO PHP 2
        // Calcular el total
        $total = number_format($_GET['unidades'] * $_GET['precio'], 2, ',', '.');
        echo "Total: " . $total . " €";
        ?>
    </p>
</body>

</html>