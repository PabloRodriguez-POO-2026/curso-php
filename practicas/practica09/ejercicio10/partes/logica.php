<?php
$enviado = $_SERVER['REQUEST_METHOD'] === 'POST';
$cliente = "";
$horas = "";
$tarifa = "";
$base = "";
$total = "";
if ($enviado) {
    $cliente = htmlspecialchars($_POST['cliente']);
    $horas = htmlspecialchars($_POST['horas']);
    $tarifa = htmlspecialchars($_POST['tarifa']);
    $base = $horas * $tarifa;
    $total = number_format($base * (1 + IVA / 100), 2, ',', '.');
    $base = number_format($base, 2, ',', '.');
}
