<?php

$enviado = $_SERVER['REQUEST_METHOD'] === 'POST';
$error = "";
$alumno = "";
$nota1 = "";
$nota2 = "";
$nota3 = "";
$media = "";

if ($enviado) {
    $alumno = trim($_POST['alumno'] ?? '');
    $nota1 = trim($_POST['nota1'] ?? '');
    $nota2 = trim($_POST['nota2'] ?? '');
    $nota3 = trim($_POST['nota3'] ?? '');

    if ($alumno === '') {
        $error = "El nombre del alumno es obligatorio.";
    } elseif (!is_numeric($nota1) || !is_numeric($nota2) || !is_numeric($nota3)) {
        $error = "Las notas deben ser números.";
    } else {
        $nota1 = (float)$nota1;
        $nota2 = (float)$nota2;
        $nota3 = (float)$nota3;

        if ($nota1 < 0 || $nota1 > 10 || $nota2 < 0 || $nota2 > 10 || $nota3 < 0 || $nota3 > 10) {
            $error = "Las notas deben estar entre 0 y 10.";
        } else {
            $media = number_format(($nota1 + $nota2 + $nota3) / 3, 2, ',', '.');
        }
    }
}
