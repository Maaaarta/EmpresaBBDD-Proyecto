<?php
require "config.php";

// Obtenir usuaris per al select
$usuaris = $conn->query("SELECT id, nom FROM Usuaris");
?>

<h1>Afegir Projecte</h1>

<form action="projectes_insert_gravar.php" method="POST">

    <label>Nom:</label>
    <input type="text" name="nom" required><br>

    <label>Responsable:</label>
    <select name="usuari_id">
        <?php while($u = $usuaris->fetch_assoc()) { ?>
            <option value="<?= $u['id'] ?>"><?= $u['nom'] ?></option>
        <?php } ?>
    </select><br>

    <label>Descripció:</label>
    <textarea name="descripcio"></textarea><br>

    <label>Data inici:</label>
    <input type="date" name="data_inici"><br>

    <label>Data fi:</label>
    <input type="date" name="data_fi"><br>

    <input type="submit" value="Afegir">
</form>
