<?php
// mostrar los numeros del 1 al 1000 separados por comas
$salida = "";
for ($i = 1; $i <= 1000; $i++) {
    $salida .= $i . ",";
}
echo $salida;
