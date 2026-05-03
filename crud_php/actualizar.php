<?php
include("conexion.php");

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$precio = $_POST['precio'];
$cantidad = $_POST['cantidad'];

$sql = "UPDATE productos 
        SET nombre='$nombre', precio='$precio', cantidad='$cantidad'
        WHERE id=$id";

if ($conexion->query($sql) === TRUE) {
    header("Location: index.php");
} else {
    echo "Error: " . $conexion->error;
}
?>