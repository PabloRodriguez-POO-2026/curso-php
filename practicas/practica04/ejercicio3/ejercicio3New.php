<?php
// Ejercicio 3 - Nueva versión
// variables
$asistencia = 75; // porcentaje de asistencia
$nota = 8.0; // nota del examen

// condición
if ($nota >= 5 && $asistencia >= 75) {
    $resultado = "Promociona de curso";
} else {
    $resultado = "No promociona de curso (requisitos no cumplidos)";
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 3 - Nueva versión</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <div class="caja1">
        <h1>Ejercicio 3 - Nueva versión</h1>
        <div><?php echo $resultado; ?></div>
    </div>
</body>

</html>