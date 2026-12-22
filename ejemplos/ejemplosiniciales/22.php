<?php
// declarar variables

$numero = 0;
$salida = "";

// entradas

$numero = random_int(1, 10);

// procesamiento

$salida = match ($numero) {
    1 => "Lunes",
    2 => "Martes",
    3 => "Miercoles",
    4 => "Jueves",
    5 => "Viernes",
    6 => "Sabado",
    7 => "Domingo",
    default => "No es un dia de la semana"
};
?>
<!-- salidas -->

<div>
    <p>El numero es:<?= $numero ?></p>
    <p>El dia es: <?= $salida ?></p>
</div>