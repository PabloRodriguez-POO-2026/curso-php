<form action="ejercicio8.php" method="post">
    <div class="campo">
        <label for="nota">Nota (0 a 10)</label>
        <input type="number" id="nota" name="nota" step="any" required
            value="<?php echo $nota; ?>">
    </div>
    <button type="submit" class="boton">Calificar</button>
</form>