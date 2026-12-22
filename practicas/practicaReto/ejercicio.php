<?php
// Constantes comerciales y tipos de cambio
const TIENDA = "Santander Tech Grupo ALPE";
const TASA_IVA = 21;
const TASA_USD = 1.085;
const TASA_GBP = 0.855;

// Datos del producto e inventario
$referencia = "ST-IOT-2026";
$producto = "Kit Arduino & Sensores IoT Avanzado";
$costeBase = 45.00;
$margenBeneficio = 20.00;
$stockUnidades = 15;

// Cálculos aritméticos aplicando round(..., 2)
$baseImponible = round($costeBase + $margenBeneficio, 2);
$cuotaIva = round($baseImponible * (TASA_IVA / 100), 2);
$totalEuros = round($baseImponible + $cuotaIva, 2);
$totalDolares = round($totalEuros * TASA_USD, 2);
$totalLibras = round($totalEuros * TASA_GBP, 2);
$valorInventario = round($totalEuros * $stockUnidades, 2);

// Metadatos de ejecución
$fechaActualizacion = date('d/m/Y');
$horaActualizacion = date('H:i');

// Formateo numérico (europeo para EUR, anglosajón para USD y GBP)
$fmtCosteBase = number_format($costeBase, 2, ',', '.') . ' €';
$fmtMargen = number_format($margenBeneficio, 2, ',', '.') . ' €';
$fmtBaseImponible = number_format($baseImponible, 2, ',', '.') . ' €';
$fmtCuotaIva = number_format($cuotaIva, 2, ',', '.') . ' €';
$fmtTotalEuros = number_format($totalEuros, 2, ',', '.') . ' €';
$fmtTotalDolares = '$ ' . number_format($totalDolares, 2, '.', ',');
$fmtTotalLibras = '£ ' . number_format($totalLibras, 2, '.', ',');
$fmtValorInventario = number_format($valorInventario, 2, ',', '.') . ' €';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $producto ?> | <?= TIENDA ?></title>
    <link rel="stylesheet" href="estilos.css">
    <link rel="icon" href="favicon-gandalf.jfif">
</head>

<body>
    <main class="contenedor-principal">
        <article class="ficha-producto">
            <header class="cabecera-ficha">
                <span class="badge-tienda"><?= TIENDA ?></span>
                <h1><?= $producto ?></h1>
                <p class="referencia">Referencia: <strong><?= $referencia ?></strong></p>
            </header>

            <section class="panel-precios" aria-label="Precios y conversión de divisas">
                <div class="precio-principal">
                    <span class="etiqueta">PVP final (IVA <?= TASA_IVA ?>% incluido)</span>
                    <strong class="cifra-euros"><?= $fmtTotalEuros ?></strong>
                </div>

                <div class="divisas-grid">
                    <div class="divisa-card">
                        <span class="divisa-label">Dólar USA (USD)</span>
                        <span class="divisa-monto"><?= $fmtTotalDolares ?></span>
                    </div>
                    <div class="divisa-card">
                        <span class="divisa-label">Libra Esterlina (GBP)</span>
                        <span class="divisa-monto"><?= $fmtTotalLibras ?></span>
                    </div>
                </div>
            </section>

            <section class="seccion-bloque" aria-label="Desglose de costes e impuestos">
                <h2>Desglose de costes e IVA</h2>
                <table class="tabla-desglose">
                    <thead>
                        <tr>
                            <th>Concepto</th>
                            <th>Importe</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Coste base de adquisición</td>
                            <td class="col-importe"><?= $fmtCosteBase ?></td>
                        </tr>
                        <tr>
                            <td>Margen comercial</td>
                            <td class="col-importe"><?= $fmtMargen ?></td>
                        </tr>
                        <tr class="fila-subtotal">
                            <td>Base imponible</td>
                            <td class="col-importe"><?= $fmtBaseImponible ?></td>
                        </tr>
                        <tr>
                            <td>Cuota de IVA (<?= TASA_IVA ?>%)</td>
                            <td class="col-importe"><?= $fmtCuotaIva ?></td>
                        </tr>
                    </tbody>
                </table>
            </section>

            <section class="seccion-bloque" aria-label="Inventario y valoración de stock">
                <h2>Control de inventario</h2>
                <div class="stock-panel">
                    <div class="stock-dato">
                        <span class="etiqueta">Unidades en almacén</span>
                        <strong><?= $stockUnidades ?> uds.</strong>
                    </div>
                    <div class="stock-dato">
                        <span class="etiqueta">Valoración total del stock</span>
                        <strong class="destacado-stock"><?= $fmtValorInventario ?></strong>
                    </div>
                </div>
            </section>

            <footer class="pie-ficha">
                <span>Cotización calculada el <?= $fechaActualizacion ?> a las <?= $horaActualizacion ?></span>
                <span>Tipos de cambio: 1 € = <?= TASA_USD ?> USD · <?= TASA_GBP ?> GBP</span>
            </footer>
        </article>
    </main>
</body>

</html>