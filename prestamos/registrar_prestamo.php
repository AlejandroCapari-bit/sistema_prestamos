<?php
include("../config/conexion.php");

if(isset($_POST['registrar']))
{
    $id_cliente = $_POST['id_cliente'];
    $monto = $_POST['monto'];
    $interes = $_POST['interes'];
    $plazo = $_POST['plazo'];

    $sql = "INSERT INTO prestamos
    (id_cliente,monto,interes,plazo)
    VALUES
    ('$id_cliente','$monto','$interes','$plazo')";

    if($conn->query($sql))
    {
        echo "<h3>Préstamo registrado correctamente</h3>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registro de Préstamos</title>
</head>
<body>

<h2>Registro de Préstamo</h2>

<form method="POST">

    ID Cliente:<br>
    <input type="number" name="id_cliente" required><br><br>

    Monto:<br>
    <input type="number" step="0.01" name="monto" required><br><br>

    Interés (%):<br>
    <input type="number" step="0.01" name="interes" required><br><br>

    Plazo (meses):<br>
    <input type="number" name="plazo" required><br><br>

    <input type="submit" name="registrar" value="Registrar Préstamo">

</form>

</body>
</html>