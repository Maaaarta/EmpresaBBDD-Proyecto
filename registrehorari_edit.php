<?php
require "config.php";

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM RegistreHorari WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
?>

<h1>Modificar Registre Horari</h1>

<form action="registrehorari_gravar.php" method="POST">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">

    <label>Tasca:</label>
    <select name="tasca_id">
        <?php
        $res_tasques = $conn->query("SELECT id, titol FROM Tasques");
        while ($t = $res_tasques->fetch_assoc()) {
            $sel = ($t['id'] == $row['tasca_id']) ? "selected" : "";
            echo "<option value='{$t['id']}' $sel>{$t['titol']}</option>";
        }
        ?>
    </select><br>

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

    <label>Hores:</label>
    <input type="number" name="hores" value="<?= $row['hores'] ?>"><br>

    <label>Data registre:</label>
    <input type="date" name="data_registre" value="<?= $row['data_registre'] ?>"><br>

    <label>Comentari:</label>
    <textarea name="comentari"><?= $row['comentari'] ?></textarea><br>

    <input type="submit" value="Gravar">
</form>