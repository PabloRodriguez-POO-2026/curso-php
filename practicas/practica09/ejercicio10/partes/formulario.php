<form action="ejercicio10.php" method="post">
    <div class="campo">
        <label for="cliente">Cliente</label>
        <input type="text" id="cliente" name="cliente"
            value="<?php echo $cliente; ?>">
    </div>
    <div class="campo">
        <label for="horas">Horas</label>
        <input type="number" id="horas" name="horas" step="any" required
            value="<?php echo $horas; ?>">
    </div>
    <div class="campo">
        <label for="tarifa">Tarifa por hora (€)</label>
        <input type="number" id="tarifa" name="tarifa" step="any" required
            value="<?php echo $tarifa; ?>">
    </div>
    <button type="submit" class="boton">Calcular</button>
</form>