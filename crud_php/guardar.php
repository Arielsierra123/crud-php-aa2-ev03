<?php
include("conexion.php");

$nombre = $_POST['nombre'];
$precio = $_POST['precio'];
$cantidad = $_POST['cantidad'];

$sql = "INSERT INTO productos (nombre, precio, cantidad)
        VALUES ('$nombre', '$precio', '$cantidad')";

if ($conexion->query($sql) === TRUE) {
    header("Location: index.php");
} else {
    echo "Error: " . $conexion->error;
}
?>