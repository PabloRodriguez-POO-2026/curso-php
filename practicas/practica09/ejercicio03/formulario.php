<form action="ejerciciooN.php" method="post">
    <div class="campo">
        <label for="base">Base (cm)</label>
        <input type="number" id="base" name="base" step="any" required
            value="<?php echo $base; ?>">
    </div>
    <div class="campo">
        <label for="altura">Altura (cm)</label>
        <input type="number" id="altura" name="altura" step="any" required
            value="<?php echo $altura; ?>">
    </div>
    <button type="submit" class="boton">Calcular</button>
</form>