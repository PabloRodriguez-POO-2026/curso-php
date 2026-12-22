<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vista Alumnos</title>
</head>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: lightgray;
    }

    h1 {
        text-align: center;
        margin: 80px;
    }

    table {
        border: 1px solid black;
        margin: 0 auto;
        padding: 10px;
        text-align: center;
    }

    th {
        color: green;
        font-weight: bold;
        padding: 10px;
    }

    td {
        border: 1px solid black;
        padding: 10px;
        margin: 15px;
        color: orange;
    }
</style>

<body>
    <h1>Alumnos</h1>
    <table>
        <tr>
            <?php foreach (array_keys($alumnos[0]) as $campo): ?>
                <th><?= $campo ?></th>
            <?php endforeach; ?>
        </tr>

        <?php foreach ($alumnos as $alumno): ?>
            <tr>
                <?php foreach ($alumno as $valor): ?>
                    <td><?= $valor ?></td>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
    </table>
</body>

</html>