<?php
// ==========================================
// Práctica 02 - Ejercicio 2: Geometría
// ==========================================
define('PI', 3.14159265);
$radio = 7; // Radio en centímetros
$perimetro = 2 * PI * $radio;
$area = PI * ($radio ** 2);
echo "<h3>Cálculos para un Círculo (Radio = $radio cm)</h3>";
echo "Perímetro (2·π·r): <strong>" . number_format($perimetro, 2) . " cm</strong><br>";
echo "Área (π·r²): <strong>" . number_format($area, 2) . " cm²</strong><br>";
