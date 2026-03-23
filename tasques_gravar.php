<?php
require "config.php";

$id = $_POST['id'];
$titol = $_POST['titol'];
$projecte_id = $_POST['projecte_id'];
$tipus_id = $_POST['tipus_id'];
$descripcio = $_POST['descripcio'];
$data_creacio = $_POST['data_creacio'];
$estat = $_POST['estat'];

$stmt = $conn->prepare("UPDATE Tasques SET titol=?, projecte_id=?, tipus_id=?, descripcio=?, data_creacio=?, estat=? WHERE id=?");
$stmt->bind_param("siisssi", $titol, $projecte_id, $tipus_id, $descripcio, $data_creacio, $estat, $id);

if ($stmt->execute()) {
    echo "<h3>Tasca actualitzada correctament</h3>";
        // Redirigir a la tabla
    header("Location: tasques.php");
} else {
    echo "Error: " . $stmt->error;
}
?>