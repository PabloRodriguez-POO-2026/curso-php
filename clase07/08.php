<?php
// Variable para almacenar el registro
$registro = [];

// Si se envió el formulario
if (isset($_GET['boton'])) {
    $registro = $_GET;
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
</head>
<style>
    body {
        font-family: Arial, sans-serif;
    }

    form {
        margin: 20px 0;
        padding: 20px;
        margin: 0 auto;
        width: 50%;
    }

    table {
        border-collapse: collapse;
    }

    th,
    td {
        padding: 5px;
    }

    table {
        margin: 0 auto;
        margin-top: 50px;
        border: 1px solid black;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        text-align: center;
    }

    td {
        text-align: center;
        padding: 20px;
    }
</style>

<body>
    <!-- Formulario de registro -->
    <form method="get">
        <div>
            <label for="nombre">Nombre:</label>
            <input type="text" name="nombre" placeholder="Nombre">
        </div>
        <div>
            <label for="apellido">Apellido:</label>
            <input type="text" name="apellido" placeholder="Apellido">
        </div>
        <button type="submit" name="boton">Enviar</button>
    </form>
    <!-- Tabla para ver los resultados -->
    <?php if (!empty($registro)) {
        include '08listar.php';
    } else {
        echo "<h3>No hay datos</h3>";
    } ?>
</body>

</html>