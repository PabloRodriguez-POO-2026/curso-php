<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>GET y POST</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <div class="caja">
        <h3 class="titulo">Búsqueda (GET)</h3>

        <form action="ejercicio11.php" method="get">
            <div class="campo">
                <label for="curso">Curso</label>
                <input type="text" id="curso" name="curso"
                    required>
            </div>
            <button type="submit" class="boton">Buscar</button>
        </form>
    </div>

    <div class="caja">
        <h3 class="titulo">Inscripción (POST)</h3>

        <form action="ejercicio11.php" method="post">
            <div class="campo">
                <label for="alumno">Alumno</label>
                <input type="text" id="alumno" name="alumno"
                    required>
            </div>
            <button type="submit" class="boton">Inscribir</button>
        </form>
    </div>

    <?php if (!empty($_POST)) { ?>
        <?php $alumno = htmlspecialchars($_POST['alumno']); ?>
        <p class="resultado">Alumno inscrito: <?php echo $alumno; ?></p>
    <?php } elseif (!empty($_GET)) { ?>
        <?php $curso = htmlspecialchars($_GET['curso']); ?>
        <p class="aviso">Curso buscado: <?php echo $curso; ?></p>
    <?php } ?>

</body>

</html>