<?php
require "config.php";

$stmt = $conn->prepare("
    INSERT INTO Tasques (titol, projecte_id, tipus_id, descripcio, data_creacio, estat)
    VALUES (?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "siisss",
    $_POST['titol'],
    $_POST['projecte_id'],
    $_POST['tipus_id'],
    $_POST['descripcio'],
    $_POST['data_creacio'],
    $_POST['estat']
);

if ($stmt->execute()) {
    header("Location: tasques.php");
    exit;
} else {
    echo "Error: " . $stmt->error;
}
?>
