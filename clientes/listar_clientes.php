<?php
include("../config/conexion.php");

$sql = "SELECT * FROM clientes";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Lista de Clientes</title>
</head>
<body>

<h2>Lista de Clientes</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>CI</th>
        <th>Teléfono</th>
        <th>Dirección</th>
    </tr>

<?php
while($fila = $resultado->fetch_assoc())
{
?>
<tr>
    <td><?php echo $fila['id']; ?></td>
    <td><?php echo $fila['nombre']; ?></td>
    <td><?php echo $fila['ci']; ?></td>
    <td><?php echo $fila['telefono']; ?></td>
    <td><?php echo $fila['direccion']; ?></td>
</tr>
<?php
}
?>

</table>

</body>
</html>