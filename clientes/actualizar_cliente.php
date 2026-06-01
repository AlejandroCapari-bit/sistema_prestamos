<?php
include("../config/conexion.php");

if(isset($_POST['actualizar']))
{
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];

    $sql = "UPDATE clientes
            SET nombre='$nombre',
                telefono='$telefono'
            WHERE id='$id'";

    if($conn->query($sql))
    {
        echo "<h3>Cliente actualizado correctamente</h3>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Actualizar Cliente</title>
</head>
<body>

<h2>Actualizar Cliente</h2>

<form method="POST">

    ID Cliente:<br>
    <input type="number" name="id" required><br><br>

    Nuevo Nombre:<br>
    <input type="text" name="nombre" required><br><br>

    Nuevo Teléfono:<br>
    <input type="text" name="telefono" required><br><br>

    <input type="submit" name="actualizar" value="Actualizar">

</form>

</body>
</html>