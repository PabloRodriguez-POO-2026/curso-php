<?php
$alumno = "Laura García";
$nota1 = 7.5;
$nota2 = 8.0;
$nota3 = 6.5;
$asistencias = 92;

$media = ($nota1 + $nota2 + $nota3) / 3;

$calificacion = match (true) {
    $media >= 9 => "Sobresaliente",
    $media >= 7 => "Notable",
    $media >= 5 => "Aprobado",
    default => "Suspenso"
};

if ($media >= 5 && $asistencias >= 80) {
    $clase = "ok";
    $resultado = "Promociona";
} else {
    $clase = "ko";
    $resultado = "No promociona";
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Práctica 5 - Ejercicio 7</title>
    <link rel="stylesheet" href="../estilos/estilos.css">
    <link rel="icon" href="../estilos/favicon-gandalf.jfif">
</head>

<body>

    <div class="caja">
        <h3 class="titulo">Boletín de evaluación</h3>
        <table class="tabla">
            <tr>
                <th>Dato</th>
                <th>Valor</th>
            </tr>
            <tr>
                <td>Alumno</td>
                <td><?= $alumno ?></td>
            </tr>
            <tr>
                <td>Nota 1</td>
                <td class="num"><?= number_format($nota1, 1, ',', '.') ?></td>
            </tr>
            <tr>
                <td>Nota 2</td>
                <td class="num"><?= number_format($nota2, 1, ',', '.') ?></td>
            </tr>
            <tr>
                <td>Nota 3</td>
                <td class="num"><?= number_format($nota3, 1, ',', '.') ?></td>
            </tr>
            <tr>
                <td>Nota media</td>
                <td class="num"><?= number_format($media, 2, ',', '.') ?></td>
            </tr>
            <tr>
                <td>Calificación</td>
                <td><?= $calificacion ?></td>
            </tr>
            <tr>
                <td>Asistencia</td>
                <td class="num"><?= $asistencias ?> %</td>
            </tr>
        </table>
        <p class="<?= $clase ?>"><?= $resultado ?></p>
    </div>

</body>

</html>