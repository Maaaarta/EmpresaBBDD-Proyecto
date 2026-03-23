<?php
require "config.php";

$projectes = $conn->query("SELECT id, nom FROM Projectes");
$tipus = $conn->query("SELECT id, nom FROM TipusTasques");
?>

<h1>Afegir Tasca</h1>

<form action="tasques_insert_gravar.php" method="POST">

    <label>Títol:</label>
    <input type="text" name="titol" required><br>

    <label>Projecte:</label>
    <select name="projecte_id">
        <?php while($p = $projectes->fetch_assoc()) { ?>
            <option value="<?= $p['id'] ?>"><?= $p['nom'] ?></option>
        <?php } ?>
    </select><br>

    <label>Tipus:</label>
    <select name="tipus_id">
        <?php while($t = $tipus->fetch_assoc()) { ?>
            <option value="<?= $t['id'] ?>"><?= $t['nom'] ?></option>
        <?php } ?>
    </select><br>

    <label>Descripció:</label>
    <textarea name="descripcio"></textarea><br>

    <label>Data creació:</label>
    <input type="date" name="data_creacio"><br>

    <label>Estat:</label>
    <input type="text" name="estat"><br>

    <input type="submit" value="Afegir">
</form>
