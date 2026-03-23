<?php
require "config.php";

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM Usuaris WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: usuaris.php");
    exit;
} else {
    echo "Error: " . $stmt->error;
}
?>
