<?php

// declarar constantes
const MIN = 1;
const MAX = 10;

// 1) acumulando en un string con un for clásico
$salida = "";
for ($i = MIN; $i <= MAX; $i++) {
    $salida .= $i . "<br>";
}

// 2) acumulando en un array con un for usando las constantes
$salida1 = [];
for ($i = MIN; $i <= MAX; $i++) {
    $salida1[] = $i;
}

// 3) vaciando una COPIA de $salida1 con un while, sin tocar el original
$copia = $salida1;       // copia independiente, para consumirla
$salida2 = [];           // aquí acumulamos lo que vamos sacando de la copia
while (count($copia) > 0) {
    $salida2[] = array_shift($copia);
}

?>
<div>
    <?= $salida ?>
</div>

<div>
    <?= implode("<br>", $salida1) ?>
</div>

<div>
    <?= implode("<br>", $salida2) ?>
</div>