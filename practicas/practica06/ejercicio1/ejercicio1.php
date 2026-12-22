<?php

$a = 16;
$b = 4;

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Práctica 6 - Ejercicio 1</title>
    <link rel="stylesheet" href="../estilos/estilos.css">
    <link rel="icon" type="image/x-icon" href="../estilos/favicon-gandalf.jfif" />
</head>

<body>

    <div class="caja">
        <h3 class="titulo">Operaciones aritméticas (a = <?= $a ?>, b = <?= $b ?>)</h3>
        <table class="tabla">
            <tr>
                <th>Operación</th>
                <th>Resultado</th>
            </tr>
            <tr>
                <td>Suma (a + b)</td>
                <td class="num"><?= $a + $b ?></td>
            </tr>
            <tr>
                <td>Resta (a - b)</td>
                <td class="num"><?= $a - $b ?></td>
            </tr>
            <tr>
                <td>Multiplicación (a x b)</td>
                <td class="num"><?= $a * $b ?></td>
            </tr>
            <tr>
                <td>División (a / b)</td>
                <td class="num"><?= $a / $b ?></td>
            </tr>
            <tr>
                <td>Resto (a % b)</td>
                <td class="num"><?= $a % $b ?></td>
            </tr>
            <tr>
                <td>Valor absoluto |b - a|</td>
                <td class="num"><?= abs($b - $a) ?></td>
            </tr>
            <tr>
                <td>Raíz cuadrada (√a)</td>
                <td class="num"><?= sqrt($a) ?></td>
            </tr>
            <tr>
                <td>Potencia (a^b)</td>
                <td class="num"><?= number_format($a ** $b, 0, ',', '.') ?></td>
            </tr>
        </table>
    </div>

</body>

</html>