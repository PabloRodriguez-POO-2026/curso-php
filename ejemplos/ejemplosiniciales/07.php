<?php
// para pruebas
// Obtengo los datos siempre
// var_dump($_REQUEST);
// obtengo los datos solo si los envio por GET
// var_dump($_GET);
// obtengo los datos solo si los envio por POST
// var_dump($_POST);

$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];


?>
<h1 style="text-align: center; padding: 20px">
    Mis datos personales
</h1>
<ul style="list-style: none; text-align: center; margin: 20px">
    <li>Nombre: <?= $nombre ?></li>
    <li>Apellido: <?= $apellido ?></li>
</ul>