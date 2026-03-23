<?php
require "config.php";

$stmt = $conn->prepare("
    INSERT INTO Projectes (nom, usuari_id, descripcio, data_inici, data_fi)
    VALUES (?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "sisss",
    $_POST['nom'],
    $_POST['usuari_id'],
    $_POST['descripcio'],
    $_POST['data_inici'],
    $_POST['data_fi']
);

if ($stmt->execute()) {
    header("Location: projectes.php");
    exit;
} else {
    echo "Error: " . $stmt->error;
}
?>
