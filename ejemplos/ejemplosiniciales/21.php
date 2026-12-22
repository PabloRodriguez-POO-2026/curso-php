<?php
// operador terenario

$nota = 0;
$resultado = "";

$nota = random_int(0, 10);

$resultado = $nota < 5 ? "Insuficiente" : ($nota < 6 ? "Suficiente" : ($nota < 7 ? "Bien" : ($nota < 9 ? "Notable" : "Sobresaliente")));

echo "La nota es $nota y el resultado es $resultado";
