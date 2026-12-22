<?php
// declarar variables
$entero = 24;
$decimal = 19.99;
$cadena = "2026";
$booleano = true;
$nulo = null;

$variable = [
    "entero" => $entero,
    "decimal" => $decimal,
    "cadena" => $cadena,
    "booleano" => $booleano,
    "nulo" => $nulo
];


?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Practica 4 - Ejercicio 1</title>
</head>
<style>
    body {
        font-family: sans-serif;
        background: #1E293B;
        color: #F8FAFC;
        text-align: center;
    }

    ul {
        list-style: none;
    }

    h4 {
        margin-top: 100px;
    }

    pre {
        text-align: center;
        background: #1E293B;
        color: #F8FAFC;
        padding: 12px;
        border-radius: 6px;
    }

    h1 {
        color: #F8FAFC;
        margin-bottom: 90px;
    }
</style>

<body>
    <div>
        <h1>Informacion relevante de las variables con foreach</h1>
        <ul>
            <?php foreach ($variable as $nombre => $valor) : ?>
                <li>Variable: <?= $nombre ?>, Valor: <?= $valor ?>, Tipo: <?= gettype($valor) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <h4>Inspeccion tecnica con var_dump</h4>
    <pre>
        <?php var_dump($variable) ?>
    </pre>
</body>

</html>