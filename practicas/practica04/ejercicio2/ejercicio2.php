<?php
// • Inicializad las variables requeridas: $precioTexto con valor "149.95 euros", $precioFloat con valor (float)$precioTexto,
// $precioEntero con valor (int)$precioTexto.


// declarar variables

$precioTexto = 149.95;
$precioFloat = (float)$precioTexto; // se mostrará el número con decimales
$precioEntero = (int)$precioTexto; // se mostrará el número sin decimales

// salida

echo "Precio en texto: ", $precioTexto, "<br>";
echo "Precio en float: ", $precioFloat, "<br>";
echo "Precio en entero: ", $precioEntero, "<br>";

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

</body>

</html>