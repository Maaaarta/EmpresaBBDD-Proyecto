<?php
require "config.php";

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM TipusTasques WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
?>

<h1>Modificar Tipus de Tasca</h1>

<form action="tipus_gravar.php" method="POST">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">

    <label>Nom:</label>
    <input type="text" name="nom" value="<?= $row['nom'] ?>"><br>

    <label>Descripció:</label>
    <textarea name="descripcio"><?= $row['descripcio'] ?></textarea><br>

    <input type="submit" value="Gravar">
</form>