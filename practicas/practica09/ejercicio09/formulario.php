<form action="ejercicio9.php" method="post">
    <div class="campo">
        <label for="grados">Temperatura (°C)</label>
        <input type="number" id="grados" name="grados" step="any" required
            value="<?php echo $grados; ?>">
    </div>
    <button type="submit" class="boton">Ver consejo</button>
</form>