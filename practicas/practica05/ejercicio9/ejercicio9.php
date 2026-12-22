<?php
const SEG_SOCIAL = 6.35;

$empleado = "Marta Ruiz";
$puesto = "Desarrolladora web";
$bruto = 1800.00;

$tipoIrpf = match (true) {
    $bruto >= 2500 => 24,
    $bruto >= 1500 => 15,
    $bruto >= 1000 => 10,
    default => 2
};

$seguridadSocial = $bruto * SEG_SOCIAL / 100;
$irpf = $bruto * $tipoIrpf / 100;
$neto = $bruto - $seguridadSocial - $irpf;

$color = $neto >= 1400 ? "#167D57" : "#B3261E";
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Práctica 5 - Ejercicio 9</title>
    <link rel="stylesheet" href="../estilos/estilos.css">
    <link rel="icon" type="image/x-icon" href="../estilos/favicon-gandalf.jfif" />
    <style>
        .titulo {
            color: #1F5FAE;
        }
    </style>
</head>

<body>

    <div class="caja">
        <h3 class="titulo">Nómina simplificada</h3>
        <table class="tabla">
            <tr>
                <th>Concepto</th>
                <th>Importe</th>
            </tr>
            <tr>
                <td>Empleado</td>
                <td>Marta Ruiz</td>
            </tr>
            <tr>
                <td>Puesto</td>
                <td>Desarrolladora web</td>
            </tr>
            <tr>
                <td>Salario bruto</td>
                <td class="num">1.800,00 €</td>
            </tr>
            <tr>
                <td>Seguridad Social (6.35 %)</td>
                <td class="num">-114,30 €</td>
            </tr>
            <tr>
                <td>IRPF (15 %)</td>
                <td class="num">-270,00 €</td>
            </tr>
        </table>
        <p>Neto a percibir:
            <strong style="color: #167D57;">1.415,70 €</strong>
        </p>
    </div>

</body>

</html>