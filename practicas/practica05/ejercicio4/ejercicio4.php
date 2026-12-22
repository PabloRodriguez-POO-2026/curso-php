<?php
// declarar variables y constantes

$alumno = "Laura Garcia";
$rol = "alumno";
$matriculaActiva = true;
$pagoAlDia = false;
$mensaje = "";

// procesamiento

$permisos = match ($rol) {
    "alumno" => "Ver temario y entregar prácticas",
    "Prfesor" => "ver, entregar y calificar",
    "Admin" => "Acceso total",
    default => "Sin permisos",
};

if ($matriculaActiva && $pagoAlDia) {
    $clase = "ok";
    $mensaje = "Acceso concedido";
} elseif ($matriculaActiva) {
    $clase = "avso";
    $mensaje = "Acceso limitado: Hay que regularizar el pago";
} else {
    $clase = " ko";
    $mensaje = "Acceso denegado: matrícula inactiva";
};

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Práctica 5 - Ejercicio 4</title>
    <link rel="icon" href="../estilos/favicon-gandalf.jfif">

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
</head>

<body>

    <div class="caja">
        <h3 class="titulo">Acceso a la plataforma</h3>
        <table class="tabla">
            <tr>
                <th>Dato</th>
                <th>Valor</th>
            </tr>
            <tr>
                <td>Alumno</td>
                <td><?= $alumno ?></td>
            </tr>
            <tr>
                <td>Rol</td>
                <td><?= $rol ?></td>
            </tr>
            <tr>
                <td>Permisos</td>
                <td><?= $permisos ?></td>
            </tr>
            <tr>
                <td>Matrícula</td>
                <td><?= $matriculaActiva ? "Activa" : "Inactiva" ?></td>
            </tr>
            <tr>
                <td>Pago</td>
                <td><?= $pagoAlDia ? "Al día" : "Pendiente" ?></td>
            </tr>
        </table>
        <p class="<?= $clase ?>"><?= $mensaje ?></p>
    </div>

</body>

</html>