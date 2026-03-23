<link rel="stylesheet" href="style.css">
<div class="container">
<?php

require "config.php";

$sql = "SELECT * FROM Usuaris";
$result = mysqli_query($conn, $sql);
?>

<h1>USUARIS</h1>

<table border="1">
<tr>
    <th>ID</th>
    <th>Nom</th>
    <th>Correu</th>
    <th>Telefon</th>
    <th>Data Alta</th>
    <th>Rol</th>
    <th>Accions</th>
</tr>

<?php
while($row = mysqli_fetch_array($result)) {
?>

<tr>
    <td><?= $row["id"] ?></td>
    <td><?= $row["nom"] ?></td>
    <td><?= $row["correu"] ?></td>
    <td><?= $row["telefon"] ?></td>
    <td><?= $row["data_alta"] ?></td>
    <td><?= $row["rol"] ?></td>
<td>
<a class="btn btn-edit" href="usuaris_edit.php?id=<?= $row["id"] ?>">
<img src="IMG/lapiz.png">
</a>

<a class="btn btn-delete" 
   href="usuaris_delete.php?id=<?= $row["id"] ?>" 
   onclick="return confirm('¿Estas seguro de que quieres eliminar este usuario? Se borraran todos los datos premanentemente.');">
    <img src="IMG/goma.png">
</a>
</a>

</td>
</tr>
<?php
}
?>
</div>
</table>
<div class="add-container">
    <a class="btn-add" href="usuaris_insert.php">+</a>
</div>
<br>
<a class="tornar_inici" href="index.php">Tornar al menú</a>