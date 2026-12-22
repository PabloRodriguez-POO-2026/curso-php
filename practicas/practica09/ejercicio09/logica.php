<?php
$enviado = $_SERVER['REQUEST_METHOD'] === 'POST';
$grados = isset($_POST['grados']) ? (float)$_POST['grados'] : '';
