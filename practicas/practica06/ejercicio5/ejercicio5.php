<?php
// iniciamos los datos
$euros = 100;
$personas = 7;

$cadaUno = 0;
$sobran = 0;
$exacto = 0;

// Proteger la división
// Abrís un if con la condición: $personas menor o igual que 0.

if ($personas > 0) {
    // Calcular el reparto con dos decimales
    $cadaUno = intdiv($euros, $personas);
    $sobran = $euros % $personas;
    $exacto = round($euros / $personas, 2);
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Práctica 6 - Ejercicio 5</title>
    <link rel="stylesheet" href="../estilos/estilos.css">
    <link rel="icon" type="image/x-icon" href="../estilos/favicon-gandalf.jfif" />
</head>

<body>
    <h1>Reparto de Euros</h1>
    <!-- Mostrar el resultado en una tabla -->
    <?php if ($personas <= 0): ?>
        <p class="error">Error: tiene que haber al menos una persona.</p>
    <?php else: ?>
        <div class="caja">
            <table class="tabla">
                <tr>
                    <th>Each one</th>
                    <th>Sobran</th>
                    <th>Exacto</th>
                </tr>
                <tr>
                    <td><?php echo $cadaUno; ?></td>
                    <td><?php echo $sobran; ?></td>
                    <td><?php echo $exacto; ?></td>
                </tr>
            </table>
            <p>Reparto exacto: <?php echo $exacto; ?></p>
        </div>
    <?php endif; ?>
</body>

</html>