<form action="ejerciciooN.php" method="post">
    <div class="campo">
        <label for="euros">Euros</label>
        <input type="number" id="euros" name="euros" step="any" required value="<?php echo $euros ?? ''; ?>">
    </div>
    <button type="submit" class="boton">Convertir</button>
</form>