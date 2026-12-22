<?php
if ($error !== "") {
    echo "<p class=\"error\">$error</p>";
}
?>
<form action="ejercicio12.php" method="post" novalidate>
    <div class="campo">
        <label for="euros">Euros</label>
        <input type="number" id="euros" name="euros" step="any"
            value="<?php echo $euros; ?>">
    </div>
    <button type="submit" class="boton">Convertir</button>
</form>