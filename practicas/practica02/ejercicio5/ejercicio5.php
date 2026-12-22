<?php
// Definicion de variables para css
$ancho = 340;
$alineacion = "center";
$colorFondo = "#E8F5EE";
$colorBorde = "#167D57";

// Declaración con define()
define('NOMBRE_DOCENTE', 'Ramón Abramo');
define('CENTRO_FORMACION', 'ALPE Formación');
// Declaración moderna con const
const ANIO_CURSO = 2026;
?>
<div style='width:<?= $ancho ?>px; background-color: <?= $colorFondo ?>; border: 2px solid <?= $colorBorde  ?>; text-align:<?= $alineacion ?>; padding: 16px; border-radius: 8px; font-family: sans-serif;'>";
    <h4 style='margin-top: 0; color: <?= $colorBorde ?>;'>Tarjeta con Estilo Dinámico</h4>
    <p>Docente: <strong> <?= NOMBRE_DOCENTE ?></strong></p>
    <p>Centro: <strong><?= CENTRO_FORMACION ?> </strong></p>
    <p>Edición del curso: <strong><?= ANIO_CURSO  ?></strong></p>
    <small>Ancho asignado: $ancho píxeles</small>
</div>