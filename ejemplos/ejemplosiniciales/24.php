<?php

$dias = [
    "Lunes",
    "Martes",
    "Miercoles",
    "Jueves",
    "Viernes",
    "Sabado",
    "Domingo",
];

// para conocer la longitud del array
$longitud = count($dias);

// para depurar la longitud del array
var_dump($longitud);

// depurar el array
var_dump($dias);

// para recorrer y mostrar el array
for ($i = 0; $i < $longitud; $i++) {
    echo "<div> {$dias[$i]} </div>";
}
// separando la logica de la vista

$salida = "";
for ($i = 0; $i < $longitud; $i++) {
    $salida .= "<div> {$dias[$i]} </div>";
}
echo $salida;
