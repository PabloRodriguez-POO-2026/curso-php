<?php

// definir constantes

define('IVA_HOSTELERIA', 10);

// variables

$cafe = 4;
$precioCafe = 1.40;
$tostadas = 2;
$precioTostadas = 2.20;

// procesamiento

$subtotal = $cafe * $precioCafe + $tostadas * $precioTostadas;
$iva = $subtotal * IVA_HOSTELERIA / 100;
$total = $subtotal + $iva;

$regalo = $total >= 10
    ? "Un chupito de la casa"
    : "Sin regalo esta vez";
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Práctica 5 - Ejercicio 2</title>
    <link rel="icon" href="../estilos/favicon-gandalf.jfif">

    <style>
        body {
            font-family: sans-serif;
            background-color: #F4F7F6;
            padding: 24px;
        }

        .caja {
            margin: 0 auto;
            width: 440px;
            background-color: #FFFFFF;
            border: 2px solid #1F5FAE;
            border-radius: 8px;
            padding: 16px;
            font-family: sans-serif;
        }

        .titulo {
            margin-top: 0;
            color: #1F5FAE;
        }

        .tabla {
            border-collapse: collapse;
            width: 100%;
            margin: 12px 0;
        }

        .tabla th,
        .tabla td {
            border: 1px solid #D5DEE3;
            padding: 6px 10px;
            text-align: left;
        }

        .tabla th {
            background-color: #1F5FAE;
            color: #FFFFFF;
        }

        .tabla td.num {
            text-align: right;
        }

        .ok,
        .ko,
        .aviso {
            padding: 8px 12px;
            border-radius: 4px;
            font-weight: bold;
        }

        .ok {
            color: #167D57;
            background-color: #E8F5EE;
            border-left: 5px solid #167D57;
        }

        .ko {
            color: #B3261E;
            background-color: #FDECEA;
            border-left: 5px solid #B3261E;
        }

        .aviso {
            color: #8A5A00;
            background-color: #FFF4D6;
            border-left: 5px solid #B26A00;
        }
    </style>
</head>

<body>

    <div class="caja">
        <h3 class="titulo">Ticket de la cafetería</h3>
        <table class="tabla">
            <tr>
                <th>Concepto</th>
                <th>Importe</th>
            </tr>
            <tr>
                <td>Cafés</td>
                <td class="num">4 ud.</td>
            </tr>
            <tr>
                <td>Tostadas</td>
                <td class="num">2 ud.</td>
            </tr>
            <tr>
                <td>Subtotal</td>
                <td class="num">10,00 €</td>
            </tr>
            <tr>
                <td>IVA (10 %)</td>
                <td class="num">1,00 €</td>
            </tr>
            <tr>
                <td>Total</td>
                <td class="num">11,00 €</td>
            </tr>
        </table>
        <p class="ok">Regalo: Un chupito de la casa</p>
    </div>

</body>

</html>