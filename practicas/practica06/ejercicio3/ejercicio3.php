<?php
// Datos iniciales
$capitalInicial = 1000.00;
$interesAnual = 3.5;
$anos = 5;

// Cálculos
$capitalFinal = $capitalInicial * pow(1 + ($interesAnual / 100), $anos);
$interesesGanados = $capitalFinal - $capitalInicial;
$rentabilidad = round(($interesesGanados / $capitalInicial) * 100, 2);

// Formateo para mostrar (opcional, con 2 decimales y coma)
$capitalInicialFmt = number_format($capitalInicial, 2, ',', '.');
$interesAnualFmt = number_format($interesAnual, 1, ',', '.');
$capitalFinalFmt = number_format($capitalFinal, 2, ',', '.');
$interesesGanadosFmt = number_format($interesesGanados, 2, ',', '.');
$rentabilidadFmt = number_format($rentabilidad, 2, ',', '.');
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Práctica 6 - Ejercicio 3</title>
    <link rel="stylesheet" href="../estilos/estilos.css">
    <link rel="icon" type="image/jfif" sizes="32x32" href="../estilos/favicon-gandalf.jfif" />

</head>

<body>
    <div class="caja">
        <h2>Interés compuesto</h2>
        <table class="tabla">
            <thead>
                <tr>
                    <th>Dato</th>
                    <th>Valor</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Capital inicial</td>
                    <td><?php echo $capitalInicialFmt; ?> €</td>
                </tr>
                <tr>
                    <td>Interés anual</td>
                    <td><?php echo $interesAnualFmt; ?> %</td>
                </tr>
                <tr>
                    <td>Años</td>
                    <td><?php echo $anos; ?></td>
                </tr>
                <tr>
                    <td>Capital final</td>
                    <td><?php echo $capitalFinalFmt; ?> €</td>
                </tr>
                <tr>
                    <td>Intereses ganados</td>
                    <td><?php echo $interesesGanadosFmt; ?> €</td>
                </tr>
                <tr>
                    <td>Rentabilidad</td>
                    <td><?php echo $rentabilidadFmt; ?> %</td>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>