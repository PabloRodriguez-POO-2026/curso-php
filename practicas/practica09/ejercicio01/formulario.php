<form action="ejercicio1.php" method="post">
    <div class="campo">
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre"
            value="<?php echo $nombre; ?>">
    </div>
    <div class="campo">
        <label for="ciudad">Ciudad</label>
        <input type="text" id="ciudad" name="ciudad"
            value="<?php echo $ciudad; ?>">
    </div>
    <button type="submit" class="boton">Saludar</button>
</form>