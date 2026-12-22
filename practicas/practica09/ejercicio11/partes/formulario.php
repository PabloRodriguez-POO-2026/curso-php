<form action="ejercicio11.php" method="get">
    <div class="campo">
        <label for="q">Buscar un curso</label>
        <input type="text" id="q" name="q"
            value="<?php echo htmlspecialchars($q); ?>">
    </div>
    <button type="submit" class="boton">Buscar</button>
</form>