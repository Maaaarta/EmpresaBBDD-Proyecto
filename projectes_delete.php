<?php
require "config.php";

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM Projectes WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: projectes.php");
    exit;
} else {
    echo "Error: " . $stmt->error;
}
?>
