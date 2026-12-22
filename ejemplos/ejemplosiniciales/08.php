<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 8</title>
</head>
<link rel="stylesheet" href="08.css">

<body>
    <div class="card">
        <h1>Formulario completo</h1>
        <p class="subtitle">Completa el formulario para enviar tus datos a 09.php</p>
        <form action="09.php" method="post">
            <div class="form-group">
                <label for="nombre">Nombre: </label>
                <input type="text" id="nombre" name="nombre" placeholder="Escribe tu nombre"></input><br>
            </div>
            <div class="form-group">
                <label for="apellido">Apellido: </label>
                <input type="text" id="apellido" name="apellido" placeholder="Escribe tu apellido"></input><br>
            </div>
            <div class="form-group">
                <label for="direccion">Direccion: </label>
                <input type="text" id="direccion" name="direccion" placeholder="Escribe tu direccion"></input><br>
            </div>
            <div class="form-group">
                <label for="codigo_postal">Codigo Postal:</label>
                <input type="number" id="codigo_postal" name="codigo_postal" placeholder="Escribe tu codigo postal"></input><br>
            </div>
            <div class="form-group">
                <label for="telefono">Telefono: </label>
                <input type="number" id="telefono" name="telefono" placeholderr="Escribe tu telefono"></input><br>
            </div>
            <div class="form-group">
                <label for="correo_electronico">Correo Electronico: </label>
                <input type="email" id="correo_electronico" name="correo_electronico" placeholder="Escribe tu correo electronico"></input><br>
            </div>
            <button type="submit" class="btn-submit" name="enviar">Enviar</button>
        </form>
    </div>
</body>

</html>