<?php
$enviado = $_SERVER['REQUEST_METHOD'] === 'POST';
$edad = "";
$mayor = false;
if ($enviado) {
    $edad = htmlspecialchars($_POST['edad']);
    $mayor = $edad >= 18;
}
