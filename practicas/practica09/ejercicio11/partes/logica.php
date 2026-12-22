<?php
$enviado = isset($_GET['q']);
$q = "";
$mayus = "";
if ($enviado) {
    $q = htmlspecialchars($_GET['q']);
    $mayus = strtoupper($q);
}
