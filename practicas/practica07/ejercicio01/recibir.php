<?php
// Recibir datos del formulario y comprobar con htmlspecialchars
$nombre = htmlspecialchars($_GET['nombre'] ?? '');
$edad = htmlspecialchars($_GET['edad'] ?? '');

// Mostrar resultado
echo "<h2>Hola, <strong>$nombre</strong></h2>";
echo "<p>Tu edad es: <strong>$edad</strong> años</p>";
