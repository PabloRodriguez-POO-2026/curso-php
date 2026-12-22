<?php

$numero = mt_rand(-2, 12);


// comprobar si el numero es mayor que 0
// si es mayor o igual que 0, indicarlo con un mensaje
// y si es menor , indicarlo con otro mensaje
var_dump($numero);
if ($numero >= 0) {
    echo "El numero es mayor o igual que 0";
} else {
    echo "El numero es menor que 0";
}
