<?php
/*
Pedir al usuario la velocidad de un vehículo por teclado y mostrar si tiene sanción.
Meter la velocidad con un numero aleatorio (entre 80 y 180)
Un radar detecta la velocidad de un vehículo en una zona de 120 km/h.
Almacenar la velocidad en una variable denominada velocidad.
Crear una variable denominada mensajeSancion donde se almacenará la salida a mostrar.
Para saber si tiene sanción comprobamos si la velocidad es estrictamente mayor que 120.
Es decir:
- si la velocidad es mayor que 120 la variable mensajeSancion valdrá "Exceso de velocidad: Multa en camino".
- si la velocidad es menor a 120 la variable mensajeSancion tendrá un texto que diga "Velocidad permitida".
- si la velocidad es igual a 120 la variable mensajeSancion valdrá "Velocidad maxima permitida".
Mostrar la velocidad en el li correspondiente manteniendo el texto que se encuentra en el li.
Mostrar el mensaje en el li correspondiente.
*/

// constantes de funcionamiento
const MINIMO = 80;
const MAXIMO = 180;

// Declaracion de variables
$velocidad = 0;
$mensajeSancion = "";

// entrada de datos
$velocidad = rand(MINIMO, MAXIMO);

// procesamiento
if ($velocidad > 120) {
    $mensajeSancion = "Exceso de velocidad: Multa en camino";
} else if ($velocidad < 120) {
    $mensajeSancion = "Velocidad permitida";
} else {
    $mensajeSancion = "Velocidad maxima permitida";
}
?>

<!-- Contenedor para el contenido principal -->
<div style="flex: 1; text-align: center; height: 87vh;">
    <h1 style="text-align: center; padding: 20px; margin-bottom: 60px;">Velocidad del vehiculo</h1>
    <ul style="list-style-type: none; padding: 20px; font-size: 20px;">
        <li style="margin-bottom: 20px;">Velocidad: <?= $velocidad ?></li>
        <li><?= $mensajeSancion ?></li>
    </ul>
</div>

<!-- Footer abajo -->
<footer style="background-color: #363; color: #fcf; margin-top: 20px; text-align: center; padding: 20px;">
    Direccion general de trafico: <a style="color: #fcf; text-decoration: none;" href="https://www.madrid.es/dgt/trafico">https://www.madrid.es/dgt/trafico</a>
</footer>