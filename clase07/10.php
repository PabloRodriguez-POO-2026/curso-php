<!-- haremos un formulario que nos pida nombre, edad y correo electronico -->
<!-- y que muestre los datos en una tabla, pero que muestre todos los datos que se hayan hecho en esa sesión -->
<!-- pondremos dos botones, uno para enviar y otro para borrar la sesion -->
<?php
session_start();

if (!isset($_SESSION['datos'])) {
    $_SESSION['datos'] = [];
}

if (isset($_GET['boton'])) {
    $_SESSION['datos'][] = $_GET;
}

if (isset($_GET['borrar'])) {
    session_destroy();
    header('Location: 10.php');
    exit;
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
        background-color: lightblue;
    }

    h2,
    h3 {
        text-align: center;
        margin: 30px 0;
    }

    form {
        margin: 20px 0;
        padding: 20px;
        margin: 0 auto;
        border: 1px solid black;
        width: 25%;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        padding: 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        background-color: lightgray;
    }

    table {
        border-collapse: collapse;
    }

    th {
        padding: 20px;
        text-align: center;
        background-color: #f2f2f2;
        border: 1px solid black;
    }

    table {
        margin: 0 auto;
        margin-top: 50px;
        border: 1px solid black;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        text-align: center;
        border-radius: 10px;
    }

    td {
        text-align: center;
        border: 1px solid black;
        padding: 20px;
        border-radius: 10px;
        background-color: lightgreen;
    }
</style>

<body>
    <h2>Datos ingresados</h2>
    <form method="get">
        <div>
            <label for="nombre">Nombre:</label>
            <input type="text" name="nombre" placeholder="Ingrese su nombre">
        </div>
        <div>
            <label for="edad">Edad:</label>
            <input type="number" name="edad" placeholder="Ingrese su edad">
        </div>
        <div>
            <label for="correo">Correo Electrónico:</label>
            <input type="email" name="correo" placeholder="Correo Electrónico">
        </div>
        <button type="submit" name="boton">Enviar</button>
    </form>
    <h3>Tabla de datos</h3>
    <?php if (!empty($_SESSION['datos'])): ?>
        <table>
            <tr>
                <th>Nombre</th>
                <th>Edad</th>
                <th>Correo Electrónico</th>
            </tr>
            <?php foreach ($_SESSION['datos'] as $dato): ?>
                <tr>
                    <td><?php echo $dato['nombre']; ?></td>
                    <td><?php echo $dato['edad']; ?></td>
                    <td><?php echo $dato['correo']; ?></td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="3">
                    <a href="10.php?borrar=1">Borrar datos</a>
                </td>
            </tr>
        </table>
    <?php endif; ?>
</body>

</html>