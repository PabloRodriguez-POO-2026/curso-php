<?php
// ENUNCIADO:
// Obtener un numero de forma aleatoria entre -10 y 10
// Indicar en pantalla si el numero generado es PAR o IMPAR
// Debe mostrarse el numero y el resultado de la comprobacion

// Algoritmo ParOImparAleatorio
//     Definir numero Como Entero

//     // Generar un número aleatorio entre -10 y 10
//     // Aleatorio(min, max) incluye ambos extremos
//     numero <- Aleatorio(-10, 10)

//     // Comprobar si es par o impar y mostrar el resultado
//     Si (numero MOD 2 = 0) Entonces
//         Escribir "El número generado es ", numero, " y es PAR."
//     SiNo
//         Escribir "El número generado es ", numero, " y es IMPAR."
//     FinSi
// FinAlgoritmo

// declaracion de variables
$numero = 0;
$resto = 0;
$salida = "";

// Generar un numero aleatorio entre -10 y 10
$numero = mt_rand(-10, 10);


// var_dump($numero);
if ($resto % 2 == 0) {
    $salida = "El numero generado es " . $resto . " y es PAR.";
} else {
    $salida = "El numero generado es " . $resto . " y es IMPAR.";
}

?>
El numero generado es: <?= $numero ?><br>
<?= $salida ?>

<hr>