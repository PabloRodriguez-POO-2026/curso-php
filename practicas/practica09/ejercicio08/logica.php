<?php
$enviado = $_SERVER['REQUEST_METHOD'] === 'POST';
$nota = "";
$aprobado = false;
if ($enviado) {
    $nota = htmlspecialchars($_POST['nota']);
    $aprobado = $nota >= 5;
}
