<?php
// haremos un programa que saque y calcule las tablas de multiplicar del 1 al 5

// declarar variables y constantes

$numeros = 0;
const INICIO = 1;
const FIN = 10;
const NUMERO_INICIAL = 1;
const NUMERO_FINAL = 5;


// recorremos las tablas de multiplicar
for ($i = INICIO; $i <= NUMERO_FINAL; $i++) {
    for ($j = NUMERO_INICIAL; $j <= FIN; $j++) {
        $numeros .= $j . " x " . $i . " = " . ($j * $i) . "<br>";
    }
}

// mostramos el resultado
echo $numeros;
