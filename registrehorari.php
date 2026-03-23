<link rel="stylesheet" href="style.css">

<div class="container">
<?php
require "config.php";

// Obtenemos todos los registros horarios
$sql = "SELECT * FROM RegistreHorari";
$result = mysqli_query($conn, $sql);
?>

<h1>REGISTRE HORARI</h1>

<table border="1">
<tr>
    <th>ID</th>
    <th>Usuari</th>
    <th>Tasca</th>
    <th>Hores</th>
    <th>Data registre</th>
    <th>Comentari</th>
    <th>Accions</th>
</tr>

<?php
while($row = mysqli_fetch_array($result)) {

    // Obtener nombre del usuario
    $usuari_nom = "Sin asignar";
    if ($row["usuari_id"] !== NULL) {
        $res_u = mysqli_query($conn, "SELECT nom FROM Usuaris WHERE id = ".$row['usuari_id']);
        if ($u = mysqli_fetch_array($res_u)) {
            $usuari_nom = $u['nom'];
        }
    }

    // Obtener nombre de la tarea
    $tasca_titol = "Sin asignar";
    if ($row["tasca_id"] !== NULL) {
        $res_t = mysqli_query($conn, "SELECT titol FROM Tasques WHERE id = ".$row['tasca_id']);
        if ($t = mysqli_fetch_array($res_t)) {
            $tasca_titol = $t['titol'];
        }
    }
?>

<tr>
    <td><?= $row["id"] ?></td>
    <td><?= $usuari_nom ?> (<?= $row["usuari_id"] ?>)</td>
    <td><?= $tasca_titol ?> (<?= $row["tasca_id"] ?>)</td>
    <td><?= $row["hores"] ?></td>
    <td><?= $row["data_registre"] ?></td>
    <td><?= $row["comentari"] ?></td>

<td>
<a class="btn btn-edit" href="registrehorari_edit.php?id=<?= $row["id"] ?>">
    <img src="IMG/lapiz.png">
</a>

<a class="btn btn-delete" 
   href="registrehorari_delete.php?id=<?= $row["id"] ?>" 
   onclick="return confirm('¿Estas seguro de que quieres eliminar este registro? Se borrarán todos los datos permanentemente.');">
    <img src="IMG/goma.png">
</a>
</td>
</tr>

<?php
}
?>
</table>

<!-- Botón de añadir -->
<div class="add-container">
    <a class="btn-add" href="registrehorari_insert.php">+</a>
</div>

<br>

<!-- Botón volver al menú -->
<a class="tornar_inici" href="index.php">Tornar al menú</a>

</div>
