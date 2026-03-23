<?php
require "config.php";

$stmt = $conn->prepare("
    INSERT INTO TipusTasques (nom, descripcio)
    VALUES (?, ?)
");

$stmt->bind_param("ss", $_POST['nom'], $_POST['descripcio']);

if ($stmt->execute()) {
    header("Location: tipus.php");
    exit;
} else {
    echo "Error: " . $stmt->error;
}
?>
