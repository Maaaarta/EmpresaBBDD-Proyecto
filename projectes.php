<link rel="stylesheet" href="style.css">
<div class="container">
<?php
require "config.php";

$sql = "SELECT * FROM Projectes";
$result = mysqli_query($conn, $sql);
?>

<h1>PROJECTES</h1>

<table border="1">
<tr>
    <th>ID</th>
    <th>Nom</th>
    <th>Usuari</th>
    <th>Descripcio</th>
    <th>Data inici</th>
    <th>Data fi</th>
    <th>Accions</th>
</tr>

<?php
while($row = mysqli_fetch_array($result)) {

    // Obtener nombre del usuario
    $usuari_nom = "No asignado";
    if ($row["usuari_id"] !== NULL) {
        $res_u = mysqli_query($conn, "SELECT nom FROM Usuaris WHERE id = ".$row['usuari_id']);
        if ($u = mysqli_fetch_array($res_u)) {
            $usuari_nom = $u['nom'];
        }
    }
?>

<tr>
    <td><?= $row["id"] ?></td>
    <td><?= $row["nom"] ?></td>

    <!-- muestra el nombre de uausuario con su id -->
    <td><?= $usuari_nom ?> (<?= $row["usuari_id"] ?>)</td>

    <td><?= $row["descripcio"] ?></td>
    <td><?= $row["data_inici"] ?></td>
    <td><?= $row["data_fi"] ?></td>

<td>
<a class="btn btn-edit" href="projectes_edit.php?id=<?= $row["id"] ?>">
<img src="IMG/lapiz.png">
</a>

<a class="btn btn-delete" 
   href="projectes_delete.php?id=<?= $row["id"] ?>" 
   onclick="return confirm('¿Estas seguro de que quieres eliminar este proyecto? Se borraran todos los datos premanentemente.');">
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
    <a class="btn-add" href="projectes_insert.php">+</a>
</div>

<br>

<a class="tornar_inici" href="index.php">Tornar al menú</a>
