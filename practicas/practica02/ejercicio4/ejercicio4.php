<?php
// Declaración con define()
define('NOMBRE_DOCENTE', 'Ramón Abramo');
define('CENTRO_FORMACION', 'ALPE Formación');
// Declaración moderna con const
const ANIO_CURSO = 2026;

echo "<p>Docente: <strong>" . NOMBRE_DOCENTE . "</strong></p>";
echo "<p>Centro: <strong>" . CENTRO_FORMACION . "</strong></p>";
echo "<p>Edición del curso: <strong>" . ANIO_CURSO . "</strong></p>";
// Si intentáis hacer: ANIO_CURSO = 2027; PHP lanzará un error fatal.
