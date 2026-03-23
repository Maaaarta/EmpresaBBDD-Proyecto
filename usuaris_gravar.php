<?php
require "config.php";

$id = $_POST['id'];
$nom = $_POST['nom'];
$correu = $_POST['correu'];
$telefon = $_POST['telefon'];
$data_alta = $_POST['data_alta'];
$rol = $_POST['rol'];

$stmt = $conn->prepare("UPDATE Usuaris SET nom=?, correu=?, telefon=?, data_alta=?, rol=? WHERE id=?");
$stmt->bind_param("sssssi", $nom, $correu, $telefon, $data_alta, $rol, $id);

if ($stmt->execute()) {
    echo "<h3>Usuari actualitzat correctament</h3>";
        // Redirigir a la tabla de los usauarios
    header("Location: usuaris.php");
} else {
    echo "Error: " . $stmt->error;
}
?>