<?php
// Hay que validar que el número no sea negativo.
// El CSS viene en fichero con un retoque azul en el <head> .
// El código que os regalo está justo después de los pasos. */

$segundos = 3725;
$horas = intdiv($segundos, 3600);
$minutos = intdiv($segundos % 3600, 60);
$segundosSueltos = $segundos % 60;
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Práctica 6 - Ejercicio 6</title>
    <link rel="stylesheet" href="../estilos/estilos.css">
    <link rel="icon" type="image/x-icon" href="../estilos/favicon-gandalf.jfif" />
</head>

<body>
    <h1>Calculadora de tiempo</h1>
    <!-- Mostrar el resultado en formato: X horas, Y minutos y Z segundos en una tabla -->
    <div class="caja">
        <table class="tabla">
            <tr>
                <td>Horas</td>
                <td><?php echo $horas; ?></td>
            </tr>
            <tr>
                <td>Minutos</td>
                <td><?php echo $minutos; ?></td>
            </tr>
            <tr>
                <td>Segundos</td>
                <td><?php echo $segundosSueltos; ?></td>
            </tr>
        </table>
    </div>
</body>

</html>