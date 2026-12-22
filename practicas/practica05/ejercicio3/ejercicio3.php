<?php
// declarar constantes y variables
const IVA = 21;

$portatiles = 2;
$precioPortatil = 549.00;

$ratones = 5;
$precioRaton = 12.50;

$monitores = 2;
$precioMonitor = 139.00;

// procesamiento de datos
$subtotal = ($portatiles * $precioPortatil) + ($ratones * $precioRaton) + ($monitores * $precioMonitor);

$descuento = $subtotal > 1000
    ? $subtotal * 0.10
    : 0;

$base = $subtotal - $descuento;
$importeIva = $base * IVA / 100;
$total = $base + $importeIva;
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Práctica 5 - Ejercicio 3</title>
    <link rel="icon" href="../estilos/favicon-gandalf.jfif">
    <link rel="stylesheet" href="../estilos/estilos.css">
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
        <h3 class="titulo">Presupuesto de material informático</h3>
        <table class="tabla">
            <tr>
                <th>Concepto</th>
                <th>Importe</th>
            </tr>
            <tr>
                <td>Portátiles</td>
                <td class="num"><?= $portatiles ?> ud.</td>
            </tr>
            <tr>
                <td>Ratones</td>
                <td class="num"><?= $ratones ?> ud.</td>
            </tr>
            <tr>
                <td>Monitores</td>
                <td class="num"><?= $monitores ?> ud.</td>
            </tr>
            <tr>
                <td>Subtotal</td>
                <td class="num"><?= number_format($subtotal, 2, ',', '.') ?> €</td>
            </tr>
            <tr>
                <td>Descuento</td>
                <td class="num">-<?= number_format($descuento, 2, ',', '.') ?> €</td>
            </tr>
            <tr>
                <td>Base imponible</td>
                <td class="num"><?= number_format($base, 2, ',', '.') ?> €</td>
            </tr>
            <tr>
                <td>IVA (<?= IVA ?> %)</td>
                <td class="num"><?= number_format($importeIva, 2, ',', '.') ?> €</td>
            </tr>
            <tr>
                <td>Total</td>
                <td class="num"><?= number_format($total, 2, ',', '.') ?> €</td>
            </tr>
        </table>
    </div>

</body>

</html>