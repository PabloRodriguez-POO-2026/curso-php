<?php

// hay que dibujar un triangulo de astericos, asi:
// *
// **
// ***
// ****
// *****

// como dato tendremos el numero de filas
$filas = 5;

// recorremos las filas
for ($i = 1; $i <= $filas; $i++) {
    // recorremos las columnas
    for ($j = 1; $j <= $i; $j++) {
        echo "*";
    }
    echo "<br>";
}
