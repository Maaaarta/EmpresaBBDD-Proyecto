<?php
require "config.php";

$id = $_GET["id"];

$stmt = $conn->prepare("SELECT * FROM Projectes WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
?>

<h1>Modificar projecte</h1>

<form action="projectes_gravar.php" method="POST">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">

    <label>Nom:</label>
    <input type="text" name="nom" value="<?= $row['nom'] ?>"><br>

    <label>Usuari:</label>
    <select name="usuari_id">
        <?php
        $res_usuaris = $conn->query("SELECT id, nom FROM Usuaris");
        while ($u = $res_usuaris->fetch_assoc()) {
            $sel = ($u['id'] == $row['usuari_id']) ? "selected" : "";
            echo "<option value='{$u['id']}' $sel>{$u['nom']}</option>";
        }
        ?>
    </select><br>

    <label>Descripció:</label>
    <textarea name="descripcio"><?= $row['descripcio'] ?></textarea><br>

    <label>Data inici:</label>
    <input type="date" name="data_inici" value="<?= $row['data_inici'] ?>"><br>

    <label>Data fi:</label>
    <input type="date" name="data_fi" value="<?= $row['data_fi'] ?>"><br>

    <input type="submit" value="Gravar">
</form>