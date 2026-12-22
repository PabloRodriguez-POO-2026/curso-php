<?php

$enviado = $_SERVER['REQUEST_METHOD'] === 'POST';
$precio = "";
$descuento = "";
$error = "";
$ahorro = 0;
$final = 0;
if ($enviado) {
    $precio = htmlspecialchars($_POST['precio']);
    $descuento = htmlspecialchars($_POST['descuento']);
    if (!is_numeric($precio) || $precio <= 0) {
        $error = "El precio tiene que ser un número positivo";
    } elseif (!is_numeric($descuento) || $descuento < 0 || $descuento > 100) {
        $error = "El descuento tiene que ser un número positivo y menor o igual a 100";
    } else {
        $ahorro = number_format($precio * $descuento / 100, 2, '.', '');
        $final = number_format($precio - $ahorro, 2, '.', '');
    }
}
