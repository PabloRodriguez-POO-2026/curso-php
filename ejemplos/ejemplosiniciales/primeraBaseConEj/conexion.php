<?php
// Conexión a la base de datos

// 1. Conectar a la base de datos
$conexion = mysqli_connect("localhost", "root", "", "curso_web");

// Cambiar la base de datos si no lo has conectado antes
// mysqli_select_db($conexion, "curso_web");

// 2. Consulta SQL
$consulta = "SELECT * FROM alumnos";

// 3. Ejecutar la consulta
$resultado = mysqli_query($conexion, $consulta);

// 4. Obtener todos los registros
$alumnos = mysqli_fetch_all($resultado, MYSQLI_ASSOC);
