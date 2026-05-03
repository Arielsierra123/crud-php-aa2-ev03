<?php
include("conexion.php");

if(isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM productos WHERE id = '$id'";

    if(mysqli_query($conexion, $sql)) {
        echo "<script>
                alert('Producto eliminado correctamente');
                window.location='index.php';
              </script>";
    } else {
        echo "Error al eliminar: " . mysqli_error($conexion);
    }
} else {
    echo "ID no recibido";
}
?>