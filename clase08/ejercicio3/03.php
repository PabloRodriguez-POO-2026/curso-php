<?php

// leo un precio y me debe indicar el descuento a aplicar

// los descuentos son:
// - si el precio es menor de 100, no hay descuento
// - si el precio es mayor o igual de 100 y menor de 200, 10%
// - si el precio es mayor o igual de 200 y menor de 300, 20%
// - si el precio es mayor o igual de 300, 30%

// crear una funcion llamada calcularDescuento que reciba el precio y devuelva el descuento aplicado

// actuva el tipado estricto para las funciones
declare(strict_types=1);

// variable para almacenar el descuento y funcion para calcularlo
$descuento = 0;
function calcularDescuento(float $precio): float
{
    $descuento = 0;
    if ($precio < 100) {
        $descuento = 0;
    } elseif ($precio >= 100 && $precio < 200) {
        $descuento = 10;
    } elseif ($precio >= 200 && $precio < 300) {
        $descuento = 20;
    } elseif ($precio >= 300) {
        $descuento = 30;
    }
    return $descuento;
}


// calculamos el precio final con funcion
$precioFinal = 0;
function calcularPrecioFinal(float $precio, float $descuento): float
{
    $precioFinal = $precio - ($precio * $descuento / 100);
    return $precioFinal;
}

// coprobacion de si se envio el formulario
if (isset($_GET['enviar'])) {
    $precio = (float)$_GET['precio']; // convertimos el precio a float con "(float)"
    $descuento = calcularDescuento($precio);
    $precioFinal = calcularPrecioFinal($precio, $descuento);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <div class="snow-container">
        <div class="snowflake">❄</div>
        <div class="snowflake">❅</div>
        <div class="snowflake">❄</div>
        <div class="snowflake">❅</div>
        <div class="snowflake">❄</div>
        <div class="snowflake">❅</div>
        <div class="snowflake">❄</div>
        <div class="snowflake">❅</div>
        <div class="snowflake">❄</div>
        <div class="snowflake">❅</div>
    </div>
    <form method="get">
        <h1>Calculadora de Descuentos</h1>
        <div>
            <label for="precio">Precio</label>
            <input type="number" name="precio" id="precio">
        </div>
        <button type="submit" name="enviar">Enviar</button>
    </form>
    <div>
        <p>El descuento es: <?= $descuento ?>%</p>
    </div>
    <div>
        <p>El precio final es: <?= $precioFinal ?></p>
    </div>
</body>

</html>