<?php

include("conexion.php");


$equipo = $_POST["Equipo"];
$liga = $_POST["Liga"];
$anio = $_POST["Anio"];
$talle = $_POST["Talle"];
$precio = $_POST["Precio"];

$nombreImagen = $_FILES["imagen"]["name"];
$tmp = $_FILES["imagen"]["tmp_name"];

move_uploaded_file($tmp,"imagenes/".$nombreImagen);

mysqli_query($conexion,

"INSERT INTO camisetas
(Equipo,Liga,Año,Talle,Precio,Imagen)

VALUES

('$Equipo','$Liga','$Anio','$Talle','$Precio','$nombreImagen')"

);

header("Location:listar.php");

?>
