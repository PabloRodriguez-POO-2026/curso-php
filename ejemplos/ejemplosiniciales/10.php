<?php
// Operadores Aritmeticos
$x = 10;
$y = 5;
echo $x + $y;
echo "<br>";
echo $x - $y;
echo "<br>";
echo $x * $y;
echo "<br>";
echo $x / $y;

var_dump($x + $y);
var_dump($x - $y);
var_dump($x * $y);
var_dump($x / $y);

// operadores logicos
var_dump($x == $y);
var_dump($x != $y);
var_dump($x > $y);
var_dump($x < $y);
var_dump($x >= $y);
var_dump($x <= $y);

// operadores de incremento y decremento
echo $x++;
echo "<br>";
echo ++$x;
echo "<br>";
echo $x--;
echo "<br>";
echo --$x;

// operadores de logicos y y o
var_dump($x === $y);
var_dump($x !== $y);
var_dump($x && $y);
var_dump($x || $y);
var_dump($x xor $y);
var_dump($x ?? $y);
var_dump($x + 5 and $y + 5);
var_dump($x or $y);
