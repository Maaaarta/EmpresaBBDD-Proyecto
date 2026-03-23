<link rel="stylesheet" href="style.css">
<div class="container">
<?php
require "config.php";

$sql = "SELECT * FROM Tasques";
$result = mysqli_query($conn, $sql);
?>

<h1>TASQUES</h1>

<table border="1">
<tr>
    <th>ID</th>
    <th>Títol</th>
    <th>Projecte</th>
    <th>Tipus</th>
    <th>Descripció</th>
    <th>Data creació</th>
    <th>Estat</th>
    <th>Accions</th>
</tr>

<?php
while($row = mysqli_fetch_array($result)) {

    // Obtener nombre del proyecto
    $projecte_nom = "";
    $res_p = mysqli_query($conn, "SELECT nom FROM Projectes WHERE id = ".$row['projecte_id']);
    if($p = mysqli_fetch_array($res_p)) {
        $projecte_nom = $p['nom'];
    }

    // Obtener nombre del tipo de tarea
    $tipus_nom = "";
    $res_t = mysqli_query($conn, "SELECT nom FROM TipusTasques WHERE id = ".$row['tipus_id']);
    if($t = mysqli_fetch_array($res_t)) {
        $tipus_nom = $t['nom'];
    }
?>

<tr>
    <td><?= $row["id"] ?></td>
    <td><?= $row["titol"] ?></td>

    <!-- aparece el nombre del proyecto con su id -->
    <td><?= $projecte_nom ?> (<?= $row["projecte_id"] ?>)</td>

    <!-- aparece el nombre del tipo de tarea con su id -->
    <td><?= $tipus_nom ?> (<?= $row["tipus_id"] ?>)</td>

    <td><?= $row["descripcio"] ?></td>
    <td><?= $row["data_creacio"] ?></td>
    <td><?= $row["estat"] ?></td>

<td>
<a class="btn btn-edit" href="tasques_edit.php?id=<?= $row["id"] ?>">
    <img src="IMG/lapiz.png">
</a>

<a class="btn btn-delete" 
   href="tasques_delete.php?id=<?= $row["id"] ?>" 
   onclick="return confirm('¿Estas seguro de que quieres eliminar esta tarea? Se borrarán todos los datos permanentemente.');">
    <img src="IMG/goma.png">
</a>
</td>
</tr>

<?php
}
?>
</div>
</table>

<div class="add-container">
    <a class="btn-add" href="tasques_insert.php">+</a>
</div>

<br>
<a class="tornar_inici" href="index.php">Tornar al menú</a>
