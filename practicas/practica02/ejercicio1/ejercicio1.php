    <?php
    // ==========================================
    // Práctica 02 - Ejercicio 1: Variables guiadas
    // ==========================================
    $nombre = "Pablo Rodríguez";
    $edad = 41;
    $estatura = 1.85; // metros
    $matriculado = true;
    echo "<h3>Ficha del Alumno (Copia y Prueba)</h3>";
    echo "Nombre: <strong>$nombre</strong><br>";
    echo "Edad: $edad años<br>";
    echo "Estatura: $estatura m<br>";
    echo "Estado de matrícula: " . ($matriculado ? "Activo en ALPE" : "Baja temporal") . "<br>";
    ?>