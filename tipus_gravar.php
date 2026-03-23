<?php
require "config.php";

$id = $_POST['id'];
$nom = $_POST['nom'];
$descripcio = $_POST['descripcio'];

$stmt = $conn->prepare("UPDATE TipusTasques SET nom=?, descripcio=? WHERE id=?");
$stmt->bind_param("ssi", $nom, $descripcio, $id);

if ($stmt->execute()) {
    echo "<h3>Tipus de tasca actualitzat correctament</h3>";
            // Redirigir a la tabla
    header("Location: tipus.php");
} else {
    echo "Error: " . $stmt->error;
}
?>