<?php
include("../config/conexion.php");

if(isset($_POST['guardar']))
{
    $nombre = $_POST['nombre'];
    $ci = $_POST['ci'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];

    $sql = "INSERT INTO clientes
    (nombre, ci, telefono, direccion)
    VALUES
    ('$nombre','$ci','$telefono','$direccion')";

    if($conn->query($sql))
    {
        echo "<h3>Cliente registrado correctamente</h3>";
    }
    else
    {
        echo "<h3>Error al registrar cliente</h3>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registro de Clientes</title>
</head>
<body>

<h2>Registro de Cliente</h2>

<form method="POST">

    Nombre:<br>
    <input type="text" name="nombre" required><br><br>

    CI:<br>
    <input type="text" name="ci" required><br><br>

    Teléfono:<br>
    <input type="text" name="telefono" required><br><br>

    Dirección:<br>
    <input type="text" name="direccion" required><br><br>

    <input type="submit" name="guardar" value="Registrar">

</form>

</body>
</html>