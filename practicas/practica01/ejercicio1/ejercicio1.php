<?php
// ==========================================
// Curso de PHP - Ramón Abramo | ALPE Formación
// Práctica 01 - Ejercicio 1: Transcribir y observar
// ==========================================
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Práctica 1 - Ejercicio 1 (Copia y Prueba)</title>
</head>

<body>
    <div>Es texto escrito directamente en HTML</div>
    <?php
    // Comentario de una sola línea con doble barra
    echo "texto escrito desde PHP<br>";
    /*
* Comentario de varias líneas
* Ideal para documentar bloques largos
*/
    print "Texto escrito desde PHP";
    ?>
    <h1>Segunda Parte</h1>
    <?php
    # Comentario de una línea tipo Unix (#)
    $a = 10; # Variable de tipo entero
    echo "Escribir en PHP para colocar el valor de la variable $a";
    ?>
</body>

</html>