<?php
require "config.php";

$tasques = $conn->query("SELECT id, titol FROM Tasques");
$usuaris = $conn->query("SELECT id, nom FROM Usuaris");
?>

<h1>Afegir Registre Horari</h1>

<form action="registrehorari_insert_gravar.php" method="POST">

    <label>Tasca:</label>
    <select name="tasca_id">
        <?php while($t = $tasques->fetch_assoc()) { ?>
            <option value="<?= $t['id'] ?>"><?= $t['titol'] ?></option>
        <?php } ?>
    </select><br>

    <label>Usuari:</label>
    <select name="usuari_id">
        <?php while($u = $usuaris->fetch_assoc()) { ?>
            <option value="<?= $u['id'] ?>"><?= $u['nom'] ?></option>
        <?php } ?>
    </select><br>

    <label>Hores:</label>
    <input type="number" name="hores" required><br>

    <label>Data registre:</label>
    <input type="date" name="data_registre"><br>

    <label>Comentari:</label>
    <textarea name="comentari"></textarea><br>

    <input type="submit" value="Afegir">
</form>
