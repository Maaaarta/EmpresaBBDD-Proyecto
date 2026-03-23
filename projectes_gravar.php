<?php
require "config.php";

$id = $_POST['id'];
$nom = $_POST['nom'];
$usuari_id = $_POST['usuari_id'];
$descripcio = $_POST['descripcio'];
$data_inici = $_POST['data_inici'];
$data_fi = $_POST['data_fi'];

$stmt = $conn->prepare("UPDATE Projectes SET nom=?, usuari_id=?, descripcio=?, data_inici=?, data_fi=? WHERE id=?");
$stmt->bind_param("sisssi", $nom, $usuari_id, $descripcio, $data_inici, $data_fi, $id);

if ($stmt->execute()) {
    echo "<h3>Projecte actualitzat correctament</h3>";
        // Redirigir a la tabla
    header("Location: projectes.php");
} else {
    echo "Error: " . $stmt->error;
}
?>