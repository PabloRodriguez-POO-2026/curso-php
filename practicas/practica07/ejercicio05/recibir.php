<?php
// recogemos los datos del formulario
$cliente = htmlspecialchars($_POST['cliente']);
$horas = htmlspecialchars($_POST['horas']);
$tarifa = htmlspecialchars($_POST['tarifa']);

$base = $horas * $tarifa;
// el iva como porcentaje
$iva = 21 / 100;

// calculamos el presupuesto sin IVA
$presupuestoSinIva = number_format($base, 2, ',', '.');

// calculamos el presupuesto con IVA
$presupuestoConIva = number_format($iva * $base + $base, 2, ',', '.');

// mostramos los datos
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <div class="caja">
        <h1>Su presupuesto</h1>
        <p class="resultado">Presupuesto base para <strong><?php echo $cliente; ?></strong> es de <strong><?php echo $presupuestoSinIva; ?></strong> euros sin IVA</p>
        <p class="resultado">Presupuesto con IVA para <strong><?php echo $cliente; ?></strong> es de <strong><?php echo $presupuestoConIva; ?></strong> euros con IVA</p>
        <p class="aviso">Gracias por su confianza, los datos han viajado por el método POST</p>
    </div>
</body>

</html>