<?php
if ($error !== "") {
    echo "<p class=\"error\">$error</p>";
}
?>
<form action="ejerciciooN.php" method="post" novalidate>
    <div class="campo">
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre"
            value="<?php echo $nombre; ?>">
    </div>
    <div class="campo">
        <label for="edad">Edad</label>
        <input type="number" id="edad" name="edad"
            value="<?php echo $edad; ?>">
    </div>
    <button type="submit" class="boton">Inscribirme</button>
</form>