<?php
// declarar constantes y variables
const PESO_EXAMEN = 0.5;
const PESO_PRACTICAS = 0.3;
const PESO_TRABAJO = 0.2;

$alumno = "Carlos Perez";
$modulo = "Bases de datos";
$examen = 4.5;
$practicas = 6.0;
$trabajo = 7.0;

// procesamiento

$media = $examen * PESO_EXAMEN
    + $practicas * PESO_PRACTICAS
    + $trabajo * PESO_TRABAJO;

if ($media >= 5 && $examen >= 4) {
    $clase = "ok";
    $mensaje = "Aprobado";
} elseif ($media >= 5) {
    $clase = "aviso";
    $mensaje = "Repetir el examen";
} else {
    $clase = "ko";
    $mensaje = "Suspenso";
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Práctica 5 - Ejercicio 8</title>
    <link rel="stylesheet" href="../estilos/estilos.css">
    <link rel="icon" type="image/x-icon" href="../estilos/favicon-gandalf.jfif" />
    <style>
        body {
            font-family: sans-serif;
            background-color: #F4F7F6;
            padding: 24px;
        }

        .caja {
            margin: 0 auto;
            width: 440px;
            background-color: #FFFFFF;
            border: 2px solid #1F5FAE;
            border-radius: 8px;
            padding: 16px;
            font-family: sans-serif;
        }

        .titulo {
            margin-top: 0;
            color: #1F5FAE;
        }

        .tabla {
            border-collapse: collapse;
            width: 100%;
            margin: 12px 0;
        }

        .tabla th,
        .tabla td {
            border: 1px solid #D5DEE3;
            padding: 6px 10px;
            text-align: left;
        }

        .tabla th {
            background-color: #1F5FAE;
            color: #FFFFFF;
        }

        .tabla td.num {
            text-align: right;
        }

        .ok,
        .ko,
        .aviso {
            padding: 8px 12px;
            border-radius: 4px;
            font-weight: bold;
        }

        .ok {
            color: #167D57;
            background-color: #E8F5EE;
            border-left: 5px solid #167D57;
        }

        .ko {
            color: #B3261E;
            background-color: #FDECEA;
            border-left: 5px solid #B3261E;
        }

        .aviso {
            color: #8A5A00;
            background-color: #FFF4D6;
            border-left: 5px solid #B26A00;
        }
    </style>
    </link>
</head>

<body>
    <div class="caja">
        <h3 class="titulo">Evaluación del módulo</h3>
        <table class="tabla">
            <tr>
                <th>Dato</th>
                <th>Valor</th>
            </tr>
            <tr>
                <td>Alumno</td>
                <td>Carlos Pérez</td>
            </tr>
            <tr>
                <td>Módulo</td>
                <td>Bases de datos</td>
            </tr>
            <tr>
                <td>Examen (50 %)</td>
                <td class="num">4,
                    5</td>
            </tr>
            <tr>
                <td>Prácticas (30 %)</td>
                <td class="num">6,
                    0</td>
            </tr>
            <tr>
                <td>Trabajo (20 %)</td>
                <td class="num">7,
                    0</td>
            </tr>
            <tr>
                <td>Nota media</td>
                <td class="num">5,
                    45</td>
            </tr>
        </table>
        <p class="ok">Aprobado</p>
    </div>
</body>

</html>