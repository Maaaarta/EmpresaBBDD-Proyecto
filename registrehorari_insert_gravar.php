<?php
require "config.php";

$stmt = $conn->prepare("
    INSERT INTO RegistreHorari (tasca_id, usuari_id, hores, data_registre, comentari)
    VALUES (?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "iiiss",
    $_POST['tasca_id'],
    $_POST['usuari_id'],
    $_POST['hores'],
    $_POST['data_registre'],
    $_POST['comentari']
);

if ($stmt->execute()) {
    header("Location: registrehorari.php");
    exit;
} else {
    echo "Error: " . $stmt->error;
}
?>
