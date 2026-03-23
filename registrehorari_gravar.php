<?php
require "config.php";
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$id = $_POST['id'];
$tasca_id = $_POST['tasca_id'];
$usuari_id = $_POST['usuari_id'];
$hores = $_POST['hores'];
$data_registre = $_POST['data_registre'];
$comentari = $_POST['comentari'];

$stmt = $conn->prepare("UPDATE RegistreHorari SET tasca_id=?, usuari_id=?, hores=?, data_registre=?, comentari=? WHERE id=?");
$stmt->bind_param("iiissi", $tasca_id, $usuari_id, $hores, $data_registre, $comentari, $id);

if ($stmt->execute()) {
    echo "<h3>Registre horari actualitzat correctament</h3>";
        // Redirigir a la tabla
    header("Location: registrehorari.php");
} else {
    echo "Error: " . $stmt->error;
}
?>