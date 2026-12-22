<?php
// • Inicializad las variables requeridas: $usuario con valor "Ramón Abramo", $rolActual con valor ROL_PROFESOR.
// • Cada variable almacenará un dato para cálculos o maquetación posterior.

// declarar variables

$usuario = "Ramón Abramo";
$rolActual = "ROL_PROFESOR";

// variables de estilo

$ancho = "250px";
$colorFondo = "lightgray";
$colorBorde = "green";
$texto = "center";
$margen = "0 auto";

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Practica 4 - Ejercicio 3</title>
</head>

<body>
    <div style="margin: <?= $margen ?>; width: <?= $ancho ?>; text-align: <?= $texto ?>; background-color: <?= $colorFondo ?>; border: 2px solid <?= $colorBorde ?>; padding: 16px; border-radius: 8px">
        <p>Usuario: <?= $usuario ?></p>
        <p>Rol actual: <?= $rolActual ?></p>
    </div>
</body>

</html>