<?php
// Práctica 03 · RETO AUTÓNOMO (SOLO OBJETIVO): Factura Eléctrica de Suministro
// Aquí calculamos una factura de luz simulada y luego pintamos el resultado en HTML.

// 1. Constantes oficiales de tarificación y suministradora
// Usamos `const` porque estos valores fijos no deberían cambiar durante la ejecución.
const COMPANIA = "Cantabria Energía · Grupo ALPE";
const PRECIO_KW_DIA = 0.1158; // Lo que cuesta cada kW contratado por cada día del período
const PRECIO_KWH = 0.1685; // Lo que cuesta cada kWh que hemos consumido
const TASA_IMPUESTO_ELECTRICO = 5.113; // Porcentaje del impuesto especial sobre la electricidad
const TASA_IVA = 21; // Porcentaje general de IVA aplicado al final

// 2. Variables de entrada (datos del contrato y del consumo)
// Estos son datos de prueba; si luego conectas un formulario o una base de datos, vendrán de ahí.
$titular = "Juan Pérez";
$dias_facturados = 30; // Días que cubre esta factura
$potenciaKw = 4.60; // Potencia contratada en kW
$consumoKwh = 245.50; // Energía consumida en kWh
$bonoSocial = false; // Booleano: true si tiene bono social activo, false si no
$incidenciaContador = null; // Si es null, asumimos que todo ha ido bien con la lectura

// 3. Cálculos aritméticos y operadores
// Término fijo de potencia: se paga tengas o no consumo, según días y potencia contratada
$costePotencia = (float)$dias_facturados * $potenciaKw * PRECIO_KW_DIA;
// Término variable de energía: depende directamente de lo que hayas gastado en kWh
$costeEnergia = $consumoKwh * PRECIO_KWH;

// Subtotal antes de impuestos y descuentos (la suma de lo fijo + lo variable)
$subtotalConsumo = $costePotencia + $costeEnergia;
// Operador ternario: si hay bono social, descontamos el 25% solo sobre la energía; si no, 0 €
$descuentoBono = $bonoSocial ? ($costeEnergia * 0.25) : 0.0;
// Restamos el descuento para sacar la base sobre la que aplicaremos impuestos
$baseTrasDescuento = $subtotalConsumo - $descuentoBono;

// Impuesto especial sobre la electricidad (5.113%) sobre la base tras el descuento
$cuotaImpuestoElectrico = $baseTrasDescuento * (TASA_IMPUESTO_ELECTRICO / 100);

// Sumamos el impuesto eléctrico para tener la base imponible real del IVA
$baseImponibleIva = $baseTrasDescuento + $cuotaImpuestoElectrico;

// Calculamos la cuota de IVA (21%) sobre esa nueva base
$cuotaIva = $baseImponibleIva * (TASA_IVA / 100);

// Total final redondeado a 2 decimales (como en cualquier factura real)
$totalFactura = round($baseImponibleIva + $cuotaIva, 2);

// Operador de fusión null (??): si $incidenciaContador es null, muestra el texto por defecto
$mensajeContador = $incidenciaContador ?? "Lectura real telegestionada conforme a normativa.";

// Metadatos adicionales para mostrar en la vista
$fechaEmision = date('d/m/Y'); // Fecha de hoy en formato español (día/mes/año)
$estadoBono = $bonoSocial ? 'Aplicado (25% energía)' : 'No aplica';

// Formateos en moneda española: coma decimal, punto de miles y el símbolo '€' al final
$fmtSubtotal = number_format($subtotalConsumo, 2, ',', '.') . ' €';
$fmtBaseTrasDescuento = number_format($baseTrasDescuento, 2, ',', '.') . ' €';
$fmtBaseIva = number_format($baseImponibleIva, 2, ',', '.') . ' €';
$fmtPotencia = number_format($costePotencia, 2, ',', '.') . ' €';
$fmtEnergia = number_format($costeEnergia, 2, ',', '.') . ' €';
$fmtBono = '-' . number_format($descuentoBono, 2, ',', '.') . ' €';
$fmtImpElect = number_format($cuotaImpuestoElectrico, 2, ',', '.') . ' €';
$fmtIva = number_format($cuotaIva, 2, ',', '.') . ' €';
$fmtTotal = number_format($totalFactura, 2, ',', '.') . ' €';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Usamos la contraccion de php para usarlo como atajo limpio de echo para meter las variables ya calculadas -->
    <title>Factura Eléctrica | <?= COMPANIA ?></title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <main class="contenedor-principal">
        <!-- Tarjeta principal que envuelve toda la factura -->
        <article class="ficha-factura">
            <!-- Cabecera oscura con el nombre de la compañía, título y datos del titular -->
            <header class="cabecera-factura">
                <span class="badge-compania"><?= COMPANIA ?></span>
                <h1>Factura Eléctrica de Suministro</h1>
                <p class="subtitulo">Titular del contrato: <strong><?= $titular ?></strong> · Emitida el <?= $fechaEmision ?></p>
            </header>

            <!-- Bloque destacado con el total a pagar y las 3 métricas clave del período -->
            <section class="panel-resumen" aria-label="Resumen de consumo y total">
                <div class="total-bloque">
                    <span class="etiqueta">Importe total de la factura</span>
                    <strong class="cifra-total"><?= $fmtTotal ?></strong>
                </div>

                <!-- Tarjetas rápidas con días, potencia y consumo -->
                <div class="parametros-grid">
                    <div class="dato-card">
                        <span class="dato-label">Período</span>
                        <span class="dato-valor"><?= $dias_facturados ?> días</span>
                    </div>
                    <div class="dato-card">
                        <span class="dato-label">Potencia</span>
                        <span class="dato-valor"><?= number_format($potenciaKw, 2, ',', '.') ?> kW</span>
                    </div>
                    <div class="dato-card">
                        <span class="dato-label">Consumo</span>
                        <span class="dato-valor"><?= number_format($consumoKwh, 2, ',', '.') ?> kWh</span>
                    </div>
                </div>
            </section>

            <!-- Información extra sobre bono social y estado de la lectura del contador -->
            <section class="seccion-bloque" aria-label="Estado del contador y bono social">
                <div class="info-grid">
                    <div class="info-box">
                        <span class="etiqueta">Bono social</span>
                        <strong><?= $estadoBono ?></strong>
                    </div>
                    <div class="info-box">
                        <span class="etiqueta">Estado del contador</span>
                        <strong><?= $mensajeContador ?></strong>
                    </div>
                </div>
            </section>

            <!-- Tabla detallada paso a paso: potencias, energías, descuentos e impuestos -->
            <section class="seccion-bloque" aria-label="Desglose de la factura">
                <h2>Desglose de conceptos e impuestos</h2>
                <table class="tabla-desglose">
                    <thead>
                        <tr>
                            <th>Concepto</th>
                            <th>Detalle / Tarifa</th>
                            <th>Importe</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Término fijo de potencia</td>
                            <td class="col-detalle"><?= $dias_facturados ?> d × <?= $potenciaKw ?> kW × <?= PRECIO_KW_DIA ?> €</td>
                            <td class="col-importe"><?= $fmtPotencia ?></td>
                        </tr>
                        <tr>
                            <td>Término variable de energía</td>
                            <td class="col-detalle"><?= $consumoKwh ?> kWh × <?= PRECIO_KWH ?> €</td>
                            <td class="col-importe"><?= $fmtEnergia ?></td>
                        </tr>
                        <tr class="fila-subtotal">
                            <td>Subtotal consumo</td>
                            <td class="col-detalle">Potencia + energía</td>
                            <td class="col-importe"><?= $fmtSubtotal ?></td>
                        </tr>
                        <tr>
                            <td>Descuento bono social</td>
                            <td class="col-detalle"><?= $bonoSocial ? '25% sobre energía' : 'Sin descuento activo' ?></td>
                            <td class="col-importe"><?= $fmtBono ?></td>
                        </tr>
                        <tr class="fila-subtotal">
                            <td>Base tras descuento</td>
                            <td class="col-detalle">Base previa a impuestos</td>
                            <td class="col-importe"><?= $fmtBaseTrasDescuento ?></td>
                        </tr>
                        <tr>
                            <td>Impuesto eléctrico</td>
                            <td class="col-detalle"><?= TASA_IMPUESTO_ELECTRICO ?>%</td>
                            <td class="col-importe"><?= $fmtImpElect ?></td>
                        </tr>
                        <tr>
                            <td>Cuota de IVA</td>
                            <td class="col-detalle"><?= TASA_IVA ?>% sobre <?= $fmtBaseIva ?></td>
                            <td class="col-importe"><?= $fmtIva ?></td>
                        </tr>
                        <tr class="fila-total">
                            <td>Total factura</td>
                            <td class="col-detalle">Redondeado a 2 decimales</td>
                            <td class="col-importe"><?= $fmtTotal ?></td>
                        </tr>
                    </tbody>
                </table>
            </section>

            <!-- Pie de factura con recordatorio de compañía y tarifas aplicadas -->
            <footer class="pie-factura">
                <span><?= COMPANIA ?></span>
                <span>Tarifas: <?= PRECIO_KW_DIA ?> €/kW·día · <?= PRECIO_KWH ?> €/kWh</span>
            </footer>
        </article>
    </main>
</body>

</html>