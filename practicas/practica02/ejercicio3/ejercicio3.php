<?php
$ancho = 340;
$colorFondo = "#E8F5EE";
$colorBorde = "#167D57";
$texto = "Este contenedor visual ha sido estilizado dinámicamente mediante variables de PHP.";
$alineacion = "center";
?>
<div style="width: <?= $ancho ?>px; background-color: <?= $colorFondo ?>; border: 2px solid <?= $colorBorde ?>; text-align: <?= $alineacion ?>; padding: 16px
; border-radius: 8px; font-family: sans-serif;">
    <h4 style="margin-top: 0; color: <?= $colorBorde ?>;">Tarjeta con Estilo Dinámico</h4>
    <p><?= $texto ?></p>
    <small>Ancho asignado: <?= $ancho ?> píxeles</small>
</div>