<?php
// ¿Han enviado el formulario? Entonces la petición es POST
$enviado = $_SERVER['REQUEST_METHOD'] === 'POST';
$nombre = "";
$ciudad = "";
if ($enviado) {
    $nombre = htmlspecialchars($_POST['nombre']);
    $ciudad = htmlspecialchars($_POST['ciudad']);
}
