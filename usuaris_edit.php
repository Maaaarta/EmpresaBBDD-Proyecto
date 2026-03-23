<?php
require "config.php";

$id = $_GET['id'];

// Prepared statement
$stmt = $conn->prepare("SELECT * FROM Usuaris WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
?>

<h1>Modificar Usuari</h1>

<form action="usuaris_gravar.php" method="POST">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">

    <label>Nom:</label>
    <input type="text" name="nom" value="<?= $row['nom'] ?>"><br>

    <label>Correu:</label>
    <input type="text" name="correu" value="<?= $row['correu'] ?>"><br>

    <label>Telefon:</label>
    <input type="text" name="telefon" value="<?= $row['telefon'] ?>"><br>

    <label>Data Alta:</label>
    <input type="date" name="data_alta" value="<?= $row['data_alta'] ?>"><br>

    <label>Rol:</label>
    <select name="rol">
        <?php
        // Ejemplo: podrías tener una tabla de roles si quieres select dinámico
        $roles = ["Administrador", "Usuari", "Tècnic", "Project Manager"];
        foreach ($roles as $r) {
            $sel = ($row['rol'] == $r) ? "selected" : "";
            echo "<option value='$r' $sel>$r</option>";
        }
        ?>
    </select><br>

    <input type="submit" value="Gravar">
</form>