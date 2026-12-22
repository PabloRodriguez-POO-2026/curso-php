<?php

// array de strings con corchetes
$dias = [
    "Lunes",
    "Martes",
];

// array de strings con parentesis diciendole que es un array (no recomendado)
$meses = array(
    "Enero",
    "Febrero",
);

// array asociativo 
$notas = [
    1 => "aprobado",
    2 => "suspenso",
];

// reintroducir elementos en el array
// añadir al final del array y de uno en uno
$dias[] = "Miercoles";
$meses[] = "Marzo";

// añadir varias cosas en un array al final del array
array_push($dias, "Jueves", "Viernes");


// testear el contenido del array
var_dump("dias", $dias);
var_dump("meses", $meses);
var_dump("notas", $notas);
?>

<!-- salida -->
<ul style="list-style: none;">
    <li>Primera posicion en dias <?= $dias[0] ?></li>
    <!-- posiciones numericas -->
    <li>Segunda posicion en meses <?= $meses[1] ?></li>
    <!-- posiciones asociativas -->
    <li>Primera posicion en notas <?= $notas[1] ?></li>
</ul>