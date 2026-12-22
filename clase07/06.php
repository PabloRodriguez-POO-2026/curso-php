<?php

$alumno = [
    [
        "Nombre" => "Juan",
        "Edad" => 25,
        "Curso" => "PHP",
        "Aprobado" => true,
        "Comentario" => "sobresaliente"
    ],
    [
        "Nombre" => "María",
        "Edad" => 23,
        "Curso" => "JavaScript",
        "Aprobado" => false,
        "Comentario" => "Necesita mejorar"
    ],
    [
        "Nombre" => "Pedro",
        "Edad" => 20,
        "Curso" => "Python",
        "Aprobado" => true,
        "Comentario" => "sobresaliente"

    ],
    [
        "Nombre" => "Ana",
        "Edad" => 22,
        "Curso" => "Java",
        "Aprobado" => false,
        "Comentario" => "Necesita mejorar"
    ]
];


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    h1 {
        text-align: center;
        margin-bottom: 120px;
    }

    table {
        border: 1px solid black;
        border-collapse: collapse;
        margin: auto;
    }

    th {
        font-weight: bold;
        border: 1px solid black;
        padding: 10px;
    }

    td {
        border: 1px solid black;
        padding: 10px;
        text-align: center;
    }

    .tabla {
        margin-top: 20px;
    }

    tr {
        background-color: lightblue;
    }
</style>

<body>
    <h1>Alumnos</h1>
    <table>
        <thead>
            <tr>
                <!-- mostramos los campos como encabezados a mano -->
                <th>Nombre</th>
                <th>Edad</th>
                <th>Curso</th>
                <th>Aprobado</th>
                <th>Comentario</th>
            </tr>
        </thead>
        <tr>
            <!-- mostramos los valores de cada alumno a mano -->
            <td><?php echo $alumno[0]["Nombre"]; ?></td>
            <td><?php echo $alumno[0]["Edad"]; ?></td>
            <td><?php echo $alumno[0]["Curso"]; ?></td>
            <td><?php echo $alumno[0]["Aprobado"] ? "✅" : "❌"; ?></td>
            <td><?php echo $alumno[0]["Comentario"]; ?></td>
        </tr>
        <tr>
            <td><?php echo $alumno[1]["Nombre"]; ?></td>
            <td><?php echo $alumno[1]["Edad"]; ?></td>
            <td><?php echo $alumno[1]["Curso"]; ?></td>
            <td><?php echo $alumno[1]["Aprobado"] ? "✅" : "❌"; ?></td>
            <td><?php echo $alumno[1]["Comentario"]; ?></td>
        </tr>
        <tr>
            <td><?php echo $alumno[2]["Nombre"]; ?></td>
            <td><?php echo $alumno[2]["Edad"]; ?></td>
            <td><?php echo $alumno[2]["Curso"]; ?></td>
            <td><?php echo $alumno[2]["Aprobado"] ? "✅" : "❌"; ?></td>
            <td><?php echo $alumno[2]["Comentario"]; ?></td>
        </tr>
        <tr>
            <td><?php echo $alumno[3]["Nombre"]; ?></td>
            <td><?php echo $alumno[3]["Edad"]; ?></td>
            <td><?php echo $alumno[3]["Curso"]; ?></td>
            <td><?php echo $alumno[3]["Aprobado"] ? "✅" : "❌"; ?></td>
            <td><?php echo $alumno[3]["Comentario"]; ?></td>
        </tr>
    </table>
    <table class="tabla">
        <thead>
            <tr>
                <!-- Mostramos los campos del array como encabezados -->
                <?php
                foreach ($alumno[0] as $campo => $valor) {
                    echo "<th>$campo</th>";
                } ?>
            </tr>
        </thead>
        <?php
        // Recorremos el array de alumnos
        foreach ($alumno as $valor) { ?>
            <?php
            // Determinamos el color de fondo según si está aprobado o no
            $color = $valor["Aprobado"] ? '#c8f7c5' : '#f7c5c5'; ?>
            <tr style="background-color: <?php echo $color; ?>;">
                <td><?php echo $valor["Nombre"]; ?></td>
                <td><?php echo $valor["Edad"]; ?></td>
                <td><?php echo $valor["Curso"]; ?></td>
                <td><?php echo $valor["Aprobado"] ? "✅" : "❌"; ?></td>
                <td><?php echo $valor["Comentario"]; ?></td>
            </tr>
        <?php } ?>
    </table>
</body>

</html>