<?php
if ($error !== "") {
    echo "<p class=\"error\">$error</p>";
}
?>
<form action="ejerciciooN.php" method="post" novalidate>
    <div class="campo">
        <label for="alumno">Alumno</label>
        <input type="text" id="alumno" name="alumno"
            value="<?php echo $alumno; ?>">
    </div>
    <div class="campo">
        <label for="nota1">Nota 1</label>
        <input type="number" id="nota1" name="nota1" step="any"
            value="<?php echo $nota1; ?>">
    </div>
    <div class="campo">
        <label for="nota2">Nota 2</label>
        <input type="number" id="nota2" name="nota2" step="any"
            value="<?php echo $nota2; ?>">
    </div>
    <div class="campo">
        <label for="nota3">Nota 3</label>
        <input type="number" id="nota3" name="nota3" step="any"
            value="<?php echo $nota3; ?>">
    </div>
    <button type="submit" class="boton">Calcular la media</button>
</form>