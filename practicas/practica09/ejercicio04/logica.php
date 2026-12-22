<?php
$enviado = $_SERVER['REQUEST_METHOD'] === 'POST';
$nombre = "";
$edad = "";
$error = "";
if ($enviado) {
    $nombre = htmlspecialchars($_POST['nombre']);
    $edad = htmlspecialchars($_POST['edad']);
    if ($nombre === "") {
        $error = "Escribid vuestro nombre";
    } elseif (!is_numeric($edad) || $edad < 0) {
        $error = "La edad tiene que ser un número positivo";
    }
}
