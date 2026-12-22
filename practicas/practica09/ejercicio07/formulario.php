<form action="ejercicio7.php" method="post">
    <div class="campo">
        <label for="edad">Edad</label>
        <input type="number" id="edad" name="edad" required
            value="<?php echo $edad; ?>">
    </div>
    <button type="submit" class="boton">Comprobar</button>
</form>