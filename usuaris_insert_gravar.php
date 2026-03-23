<?php
require "config.php";

$nom = $_POST['nom'];
$correu = $_POST['correu'];
$telefon = $_POST['telefon'];
$data_alta = $_POST['data_alta'];
$rol = $_POST['rol'];

$stmt = $conn->prepare("INSERT INTO Usuaris (nom, correu, telefon, data_alta, rol) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $nom, $correu, $telefon, $data_alta, $rol);

if ($stmt->execute()) {
    header("Location: usuaris.php");
    exit;
} else {
    echo "Error: " . $stmt->error;
}
?>
