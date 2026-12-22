<?php
$euros = "";
$dolares = "";
$error = "";
const CAMBIO = 1.08;
$enviado = isset($_POST['euros']);
if ($enviado) {
    $euros = trim($_POST['euros']);
    if ($euros === "") {
        $error = "El campo euros es obligatorio.";
    } elseif (!is_numeric($euros)) {
        $error = "El campo euros debe ser un número.";
    } else {
        $euros = floatval($euros);
        $dolares = number_format($euros * CAMBIO, 2, ',', '.');
    }
}
