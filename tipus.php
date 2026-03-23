<link rel="stylesheet" href="style.css">
<div class="container">
<?php
require "config.php";

$sql = "SELECT * FROM TipusTasques";
$result = mysqli_query($conn, $sql);
?>

<h1>TIPUS DE TASQUES</h1>

<table border="1">
<tr>
    <th>ID</th>
    <th>Nom</th>
    <th>Descripcio</th>
    <th>Accions</th>
</tr>

<?php
while($row = mysqli_fetch_array($result)) {
?>

<tr>
    <td><?= $row["id"] ?></td>
    <td><?= $row["nom"] ?></td>
    <td><?= $row["descripcio"] ?></td>
<td>
<a class="btn btn-edit" href="tipus_edit.php?id=<?= $row["id"] ?>">
<img src="IMG/lapiz.png">
</a>

<a class="btn btn-delete" 
   href="tipus_delete.php?id=<?= $row["id"] ?>" 
   onclick="return confirm('¿Estas seguro de que quieres eliminar este tipo? Se borraran todos los datos premanentemente.');">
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
    <a class="btn-add" href="tipus_insert.php">+</a>
</div>
<br>
<a class="tornar_inici" href="index.php">Tornar al menú</a>