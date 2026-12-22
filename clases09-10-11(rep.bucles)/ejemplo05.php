<?php
// mostrar 5 cajas con la anchura dada por los siguientes valores del array anchos y los colores cogerlos del array colores

// salida
/*
<div style="display: flex; flex-direction: column; gap: 10px;">
    <div style="width: 100px; height: 50px; background-color: red;"></div>
    <div style="width: 200px; height: 50px; background-color: blue;"></div>
    <div style="width: 150px; height: 50px; background-color: green;"></div>
    <div style="width: 300px; height: 50px; background-color: yellow;"></div>
    <div style="width: 250px; height: 50px; background-color: purple;"></div>
</div>
*/

// declaramos arrays con los anchos y colores
$anchos = [
    '100px',
    '200px',
    '150px',
    '300px',
    '250px',
    '120px',
    '180px',
    '220px',
    '160px',
];

$anchosMax = array_slice($anchos, 0, 5);

$colores = [
    'red',
    'blue',
    'green',
    'yellow',
    'purple',
    'orange',
    'pink',
    'brown',
    'gray',
];

// Sacamos los primeros 5 colores del array colores
$coloresMax = array_slice($colores, 0, 5);


// Numero de barras a mostrar mediante constante
const NUMERO = 5;
$salida = "";

// Mostrar las barras a pelo
foreach ($coloresMax as $indice => $color) {
    $ancho = $anchosMax[$indice];
    $salida .= "<div style='width: {$ancho}; margin: 10px; height: 50px; background-color: {$color};'></div>";
}

// Función que crea las barras
function barras($colores, $anchos, $numero)
{
    $salida = "";
    for ($i = 0; $i < $numero; $i++) {
        $salida .= "<div style='width: {$anchos[$i]}; margin: 10px; height: 50px; background-color: {$colores[$i]};'></div>";
    }
    return $salida;
}

// Mostrar las barras mediante el bucle foreach
echo $salida;

// Mostrar las barras mediante la función
echo barras($coloresMax, $anchosMax, NUMERO);
