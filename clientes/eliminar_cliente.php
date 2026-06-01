<?php
include("../config/conexion.php");

if(isset($_POST['eliminar']))
{
    $id = $_POST['id'];

    $sql = "DELETE FROM clientes
            WHERE id='$id'";

    if($conn->query($sql))
    {
        echo "<h3>Cliente eliminado correctamente</h3>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Eliminar Cliente</title>
</head>
<body>

<h2>Eliminar Cliente</h2>

<form method="POST">

    ID Cliente:<br>
    <input type="number" name="id" required><br><br>

    <input type="submit" name="eliminar" value="Eliminar">

</form>

</body>
</html>