<?php

include("conexion.php");

$id = $_GET["id"];

// Buscar el nombre de la imagen
$consulta = mysqli_query($conexion, "SELECT Imagen FROM camisetas WHERE id=$id");

$fila = mysqli_fetch_array($consulta);

// Eliminar la imagen de la carpeta (si existe)
if(file_exists("imagenes/".$fila["Imagen"]))
{
    unlink("imagenes/".$fila["Imagen"]);
}

// Eliminar el registro de la base de datos
mysqli_query($conexion, "DELETE FROM camisetas WHERE id=$id");

// Volver al catálogo
header("Location:listar.php");

?>
