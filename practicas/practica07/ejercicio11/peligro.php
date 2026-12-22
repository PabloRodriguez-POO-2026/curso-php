<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>El peligro de $_REQUEST</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <div class="caja">
        <h3 class="titulo">El peligro de $_REQUEST</h3>

        <form action="peligro.php?dato=desde-la-URL" method="post">
            <div class="campo">
                <label for="dato">Dato</label>
                <input type="text" id="dato" name="dato" required>
            </div>
            <button type="submit" class="boton">Probar</button>
        </form>

        <p class="aviso">
            <?php
            if (isset($_REQUEST['dato'])) {
                echo "GET: " . htmlspecialchars($_GET['dato']) . "<br>";
                echo "POST: " . htmlspecialchars($_POST['dato']) . "<br>";
                echo "REQUEST: " . htmlspecialchars($_REQUEST['dato']);
            }
            ?>
        </p>
    </div>

</body>

</html>