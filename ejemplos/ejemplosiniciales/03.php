<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tercer ejemplo de PHP</title>
</head>

<body style="background-color: lightblue">

    <h1 style="text-align: center; color:green; font-size: 70px">
        Mi primera pagina en PHP
    </h1>
    <!-- Impresion larga -->
    <p style="text-align: center; color:blue; font-size: 50px; padding-top:20px">
        <?php
        echo "La fecha de hoy es: " . date("d/m/y") . "<br>" . "Mi nombre es: {$nombre}";
        ?>
    </p>
    <!-- Impresion corta -->
    <p style="text-align: center; color:violet; font-size: 50px; padding-top:20px">
        Hoy es <?= date("d/m/y") ?>
    </p>
</body>

</html>