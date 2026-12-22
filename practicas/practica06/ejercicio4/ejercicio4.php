<?php
$dividendo = 50;
$divisor = 7; // Probad con 0 y con otro número

$errorDivisor = ($divisor === 0);
$cociente = null;
$resto = null;
$decimalFormateado = null;

if (!$errorDivisor) {
    $cociente = intdiv($dividendo, $divisor);
    $resto = $dividendo % $divisor;
    $decimal = $dividendo / $divisor;
    $decimalFormateado = number_format($decimal, 2, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Práctica 6 - Ejercicio 4</title>
    <link rel="stylesheet" href="../estilos/estilos.css">
    <link rel="icon" type="image/x-icon" href="../estilos/favicon-gandalf.jfif" />
</head>

<body>

    <div class="caja">
        <h3 class="titulo">División segura</h3>
        <?php if ($errorDivisor): ?>
            <p class='error'>Error: División entre cero no permitida.</p>
        <?php else: ?>
            <p>División: <?= $dividendo ?> / <?= $divisor ?></p>
            <p>Cociente entero: <?= $cociente ?> | Resto: <?= $resto ?></p>
            <p class='ok'>Resultado decimal: <?= $decimalFormateado ?></p>
        <?php endif; ?>
    </div>

</body>

</html>