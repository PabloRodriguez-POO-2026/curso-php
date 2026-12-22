<?php

$cambio = 1.08;

// Obtener el método de envío con POST
$enviado = $_SERVER['REQUEST_METHOD'];

// Verificar si el formulario fue enviado
if ($enviado === 'POST') {
    // Obtener el valor en euros con htmlspecialchars
    $euros = htmlspecialchars($_POST['euros']);

    // Convertir a dólares limitando a dos decimales
    $dolares = number_format($euros * $cambio, 2, '.', '');
}
