<?php
require "config.php";

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM Tasques WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
?>

<h1>Modificar Tasca</h1>

<form action="tasques_gravar.php" method="POST">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">

    <label>Títol:</label>
    <input type="text" name="titol" value="<?= $row['titol'] ?>"><br>

    <label>Projecte:</label>
    <select name="projecte_id">
        <?php
        $res_proj = $conn->query("SELECT id, nom FROM Projectes");
        while ($p = $res_proj->fetch_assoc()) {
            $sel = ($p['id'] == $row['projecte_id']) ? "selected" : "";
            echo "<option value='{$p['id']}' $sel>{$p['nom']}</option>";
        }
        ?>
    </select><br>

    <label>Tipus de tasca:</label>
    <select name="tipus_id">
        <?php
        $res_tipus = $conn->query("SELECT id, nom FROM TipusTasques");
        while ($t = $res_tipus->fetch_assoc()) {
            $sel = ($t['id'] == $row['tipus_id']) ? "selected" : "";
            echo "<option value='{$t['id']}' $sel>{$t['nom']}</option>";
        }
        ?>
    </select><br>

    <label>Descripció:</label>
    <textarea name="descripcio"><?= $row['descripcio'] ?></textarea><br>

    <label>Data creació:</label>
    <input type="date" name="data_creacio" value="<?= $row['data_creacio'] ?>"><br>

    <label>Estat:</label>
    <input type="text" name="estat" value="<?= $row['estat'] ?>"><br>

    <input type="submit" value="Gravar">
</form>