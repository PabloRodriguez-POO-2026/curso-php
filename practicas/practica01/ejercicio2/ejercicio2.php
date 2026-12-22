<?php
// ==========================================
// Práctica 01 - Ejercicio 2: Observar comillas
// ==========================================
$nombre = "Ramón Abramo";
$curso = "PHP y Programación Orientada a Objetos";
// 1. Con comillas dobles: interpola la variable automáticamente
echo "Hola, mi nombre es $nombre y soy el profesor del curso.<br>";
// 2. Con comillas simples: NO interpreta la variable (sale literal)
echo 'Hola, mi nombre es $nombre (fijaos que no sale el nombre real)<br>';
// 3. Anidando comillas distintas para nombres con comillas
echo "El profesor dijo: 'Bienvenidos a ALPE Formación'<br>";
echo 'El curso se llama "Desarrollo Web Backend"<br>';
