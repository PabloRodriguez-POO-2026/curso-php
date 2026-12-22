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
    // 1º: los espacios de esta fila
    for ($j = 1; $j <= $filas - $i; $j++) {
        echo "&nbsp;";
    }
    // 2º: los asteriscos de esta fila (el que ya tenías)
    for ($c = 1; $c <= $i; $c++) {
        echo "*";
    }
    echo "<br>";
}
