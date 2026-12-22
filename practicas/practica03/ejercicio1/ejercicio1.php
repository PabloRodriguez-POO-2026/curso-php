<?php
$servidor = "Apache 2.4 (laragon)";
$versionPhp = phpversion();
$docente = "Ramón Abramo";
$centro = "ALPE Formación";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 1 Práctica 03</title>
</head>

<body>
    <table style="border-collapse: collapse; width: auto; background-color: #f1f1f1; margin: 0 auto;">
        <tr>
            <td style="text-align: right; font-weight: bold; padding: 16px;">Servidor:</td>
            <td style="text-align: left; padding: 6px;"><?= $servidor ?></td>
        </tr>
        <tr>
            <td style="text-align: right; font-weight: bold; padding: 16px;">Versión PHP:</td>
            <td style="text-align: left; padding: 6px;"><?= $versionPhp ?></td>
        </tr>
        <tr>
            <td style="text-align: right; font-weight: bold; padding: 16px;">Docente:</td>
            <td style="text-align: left; padding: 6px;"><?= $docente ?></td>
        </tr>
        <tr>
            <td style="text-align: right; font-weight: bold; padding: 16px;">Centro:</td>
            <td style="text-align: left; padding: 6px;"><?= $centro ?></td>
        </tr>
    </table>
</body>

</html>