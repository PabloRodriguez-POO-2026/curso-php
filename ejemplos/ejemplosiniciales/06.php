<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 6</title>
</head>

<body>
    <h1 style="text-align: center; color:green; font-size: 70px">
        Mi primer formulario en PHP
    </h1>
    <form action="07.php" method="post" style="padding:20px; text-align:center">
        <div>
            <label>Nombre:</label>
            <input type=" text" name="nombre" style=padding:10px; placeholder="Escribe tu nombre"></input>
        </div>
        <div>
            <label>Apellido:</label>
            <input type=" text" name="apellido" style=padding:10px; placeholder="Escribe tu apellido"></input>
        </div>
        <button style="padding:10px; margin:10px">Enviar</button><br>
    </form>
</body>

</html>