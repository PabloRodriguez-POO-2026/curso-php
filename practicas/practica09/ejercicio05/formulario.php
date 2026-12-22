<?php
if ($error !== "") {
    echo "<p class=\"error\">$error</p>";
}
?>
<form action="ejerciciooN.php" method="post">
    <div class="campo">
        <label for="precio">Precio (€)</label>
        <input type="number" id="precio" name="precio" step="any"
            value="<?php echo $precio; ?>">
    </div>
    <div class="campo">
        <label for="descuento">Descuento (%)</label>
        <input type="number" id="descuento" name="descuento" step="any"
            value="<?php echo $descuento; ?>">
    </div>
    <button type="submit" class="boton">Calcular</button>
</form>