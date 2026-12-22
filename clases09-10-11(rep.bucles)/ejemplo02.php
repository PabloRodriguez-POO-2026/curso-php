<?php

// declarar variables y constantes y arrays

$colores = ["red", "green", "blue"];

$datos = [
    "nombre" => "Juan",
    "edad" => 30,
    "email" => "juan@ejemplo.com"
];

// procedimiento
$salida = "";

foreach ($colores as $color) {
    $salida .= "<div style='background-color: {$color};'></div>  ";
    foreach ($datos as $dato) {
        $salida .= "<div style='background-color: {$color};'>{$dato}</div>";
    }
}


foreach ($colores as $color) {
    $salida .= "<div style='background-color: {$color};'></div>  ";
    foreach ($datos as $dato) {
?>
        <ul>
            <li style="background-color: <?php echo $color; ?>"><?php echo $dato; ?></li>
        </ul>
<?php
    }
}

$salida1 = "";
$salida1 .= "<ul>";
foreach ($datos as $clave => $dato) {
    $salida1 .= "<li>{$clave}: {$dato}</li>  ";
}
$salida1 .= "</ul>";
?>

<?= $salida ?>

<?= $salida1 ?>