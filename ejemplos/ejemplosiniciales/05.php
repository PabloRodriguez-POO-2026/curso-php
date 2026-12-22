<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 5</title>
</head>

<body>
    <div style="background-color: lightblue; padding: 20px; text-align: center">
        <?php
        // declaro variable y le asigno un valor
        $fecha = date("d/m/y");

        // imprimo el valor de la variable
        echo "<p>La fecha de hoy es: {$fecha}</p>";
        ?>

        <ul>
            <li>
                Fecha actual: <?= $fecha ?>
            </li>
        </ul>
    </div>
</body>

</html>