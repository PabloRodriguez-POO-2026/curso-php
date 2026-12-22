<?php

$enviado = $_SERVER['REQUEST_METHOD'];

$base = $_POST['base'] ?? '';
$altura = $_POST['altura'] ?? '';



if ($enviado === 'POST') {
    $area = $base * $altura;
    $perimetro = 2 * ($base + $altura);
}
