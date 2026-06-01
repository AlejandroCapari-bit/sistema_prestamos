<?php

include("../config/conexion.php");

$usuario = $_POST['usuario'];
$clave = $_POST['clave'];

$sql = "SELECT * FROM usuarios
        WHERE usuario='$usuario'
        AND clave='$clave'";

$resultado = $conn->query($sql);

if($resultado->num_rows > 0)
{
    echo "<h2>Bienvenido al Sistema</h2>";
}
else
{
    echo "<h2>Usuario o contraseña incorrectos</h2>";
}

?>