<!-- Ejercicio 15
    1- Crear variables y constantes
    2- Generar una nota aleatoria
    3- Comprobar si es insuficiente, suficiente, notable o sobresaliente mediante un switch
    4- Mostrar la nota y el resultado -->
<?php
// constantes de funcionamiento

const MINIMO = 0;
const MAXIMO = 10;

// delcarar variables

$nota = 0; // variablle para almacenar la nota
$resultado = ""; // variable para almacenar el resultado

// entradas

$nota = rand(MINIMO, MAXIMO); // generar un numero aleatorio entre 0 y 10

// procesamiento con if

// if ($nota < 5) {
//     $resultado = "Insuficiente";
// } else if ($nota < 6) {
//     $resultado = "Suficiente";
// } else if ($nota < 7) {
//     $resultado = "bien";
// } else if ($nota < 9) {
//     $resultado = "Notable";
// } else {
//     $resultado = "Sobresaliente";
// }

// procesamiento con switch, (mejor con if)

switch (true) {
    case $nota < 5:
        $resultado = "Insuficiente";
        break;
    case $nota < 6:
        $resultado = "Suficiente";
        break;
    case $nota < 7:
        $resultado = "bien";
        break;
    case $nota < 9:
        $resultado = "Notable";
        break;
    default:
        $resultado = "Sobresaliente";
        break;
}

// salidas
?>

<div style="text-align: center;">
    <h1 style="margin-bottom: 50px" ;>La nota es:<?= $nota ?></h1>
    <p>El resultado es:<?= $resultado ?></p>
</div>