<?php
require "config.php";
?>
<h1>Afegir Usuari</h1>
<form action="usuaris_insert_gravar.php" method="POST">

    <label>Nom:</label>
    <input type="text" name="nom" required><br>
    <label>Correu:</label>
    <input type="email" name="correu" required><br>
    <label>Telefon:</label>
    <input type="text" name="telefon"><br>
    <label>Data Alta:</label>
    <input type="date" name="data_alta"><br>
    <label>Rol:</label>
    <select name="rol">

        <option value="Administrador">Administrador</option>
        <option value="Usuari">Usuari</option>
        <option value="Tècnic">Tècnic</option>
        <option value="Project Manager">Project Manager</option>
    </select><br>

    <input type="submit" value="Afegir">
</form>
