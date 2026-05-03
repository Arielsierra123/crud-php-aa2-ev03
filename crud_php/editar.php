<?php
include("conexion.php");

$id = $_GET['id'];
$sql = "SELECT * FROM productos WHERE id=$id";
$resultado = $conexion->query($sql);
$fila = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>
</head>
<body>
    <h2>Editar Producto</h2>

    <form action="actualizar.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $fila['id']; ?>">
        <input type="text" name="nombre" value="<?php echo $fila['nombre']; ?>" required>
        <input type="number" step="0.01" name="precio" value="<?php echo $fila['precio']; ?>" required>
        <input type="number" name="cantidad" value="<?php echo $fila['cantidad']; ?>" required>
        <button type="submit">Actualizar</button>
    </form>
</body>
</html>