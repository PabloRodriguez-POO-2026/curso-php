<?php
// Crear los datos
$ancho = 6;
$alto = 8;
$radio = 5;

// Calcular datos del rectángulo
$areaRectangulo = $ancho * $alto;
$perimetroRectangulo = 2 * ($ancho + $alto);
$diagonalRectangulo = sqrt($ancho ** 2 + $alto ** 2);

// Calcular datos del círculo redondeados a 2 decimales
$areaCirculo = round(pi() * ($radio ** 2), 2);
$longitudCircunferencia = round(2 * pi() * $radio, 2);

// Formatear decimales con coma para mostrar en pantalla
$areaCirculoTexto = number_format($areaCirculo, 2, ',', '');
$longitudCircunferenciaTexto = number_format($longitudCircunferencia, 2, ',', '');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Práctica 6 - Ejercicio 2</title>
    <link rel="stylesheet" href="../estilos/estilos.css">
    <link rel="icon" type="image/x-icon" href="../estilos/favicon-gandalf.jfif" />
</head>

<body>
    <div class="caja">
        <h2>Figuras: rectángulo y círculo</h2>
        <table class="tabla">
            <thead>
                <tr>
                    <th>Dato</th>
                    <th>Valor</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Ancho del rectángulo</td>
                    <td><?php echo $ancho; ?> cm</td>
                </tr>
                <tr>
                    <td>Alto del rectángulo</td>
                    <td><?php echo $alto; ?> cm</td>
                </tr>
                <tr>
                    <td>Radio del círculo</td>
                    <td><?php echo $radio; ?> cm</td>
                </tr>
                <tr>
                    <td>Área del rectángulo</td>
                    <td><?php echo $areaRectangulo; ?> cm&sup2;</td>
                </tr>
                <tr>
                    <td>Perímetro del rectángulo</td>
                    <td><?php echo $perimetroRectangulo; ?> cm</td>
                </tr>
                <tr>
                    <td>Diagonal del rectángulo</td>
                    <td><?php echo $diagonalRectangulo; ?> cm</td>
                </tr>
                <tr>
                    <td>Área del círculo</td>
                    <td><?php echo $areaCirculoTexto; ?> cm&sup2;</td>
                </tr>
                <tr>
                    <td>Longitud de la circunferencia</td>
                    <td><?php echo $longitudCircunferenciaTexto; ?> cm</td>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>