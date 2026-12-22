<?php
// mostrar 5 cajas con la anchura dada por los siguientes valores del array anchos

// salida
/*
<div style="display: flex; flex-direction: column; gap: 10px;">
    <div style="width: 100px; height: 50px; background-color: black;"></div>
    <div style="width: 200px; height: 50px; background-color: black;"></div>
    <div style="width: 150px; height: 50px; background-color: black;"></div>
    <div style="width: 300px; height: 50px; background-color: black;"></div>
    <div style="width: 250px; height: 50px; background-color: black;"></div>
</div>
*/

// declaramos array con los anchos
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

// declaramos constante con el numero de barras a mostrar
const NUMERO = 5;

// sacamos los primeros 5 anchos del array anchos
$anchosMax = array_slice($anchos, 0, NUMERO);

$salida = "";

// recorremos las barras
foreach ($anchosMax as $ancho) {
    $salida .= "<div style='width: {$ancho};margin: 10px; height: 50px; background-color: black;'></div>";
}

// recorremos el array con una funcion del propio array
$salida1 = array_map(function ($ancho) {
    return "<div style='width: {$ancho};margin: 10px; height: 50px; background-color: black;'></div>";
}, $anchosMax);

// mostramos las barras
echo $salida;

// mostramos las barras con implode
echo implode('', $salida1);
