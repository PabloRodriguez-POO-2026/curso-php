<?php
$tipo = "senior";
$entradas = 3;
$dia = "miércoles";

$precioUnitario = match ($tipo) {
    "adulto" => 9.00,
    "infantil" => 6.00,
    "senior" => 5.50,
    default => 9.00
};

$descuento = $dia == "miércoles" ? 50 : 0;

$total = $entradas * $precioUnitario * (100 - $descuento) / 100;

$clase = $descuento > 0 ? "ok" : "aviso";
$mensaje = $descuento > 0 ? "Día del espectador" : "Tarifa normal";
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Práctica 5 - Ejercicio 6</title>
    <link rel="stylesheet" href="../estilos/estilos.css">
    <link rel="icon" href="../estilos/favicon-gandalf.jfif">
    <style>
        .titulo {
            color: #1F5FAE;
        }

        .caja {
            border-color: #1F5FAE;
        }
    </style>
</head>

<body>

    <div class="caja">
        <h3 class="titulo">Entradas del cine</h3>
        <table class="tabla">
            <tr>
                <th>Dato</th>
                <th>Valor</th>
            </tr>
            <tr>
                <td>Tipo de entrada</td>
                <td>senior</td>
            </tr>
            <tr>
                <td>Entradas</td>
                <td class="num">3</td>
            </tr>
            <tr>
                <td>Precio unitario</td>
                <td class="num">5,50 €</td>
            </tr>
            <tr>
                <td>Día</td>
                <td>miércoles</td>
            </tr>
            <tr>
                <td>Descuento</td>
                <td class="num">50 %</td>
            </tr>
            <tr>
                <td>Total</td>
                <td class="num">8,25 €</td>
            </tr>
        </table>
        <p class="ok">Día del espectador</p>
    </div>

</body>

</html>