<?php

include("conexion.php");

$id = $_GET["id"];

if(isset($_POST["guardar"]))
{

    $equipo = $_POST["equipo"];
    $liga = $_POST["liga"];
    $anio = $_POST["anio"];
    $talle = $_POST["talle"];
    $precio = $_POST["precio"];

    if($_FILES["imagen"]["name"] != "")
    {

        $nombreImagen = $_FILES["imagen"]["name"];
        $tmp = $_FILES["imagen"]["tmp_name"];

        move_uploaded_file($tmp,"imagenes/".$nombreImagen);

        mysqli_query($conexion,

        "UPDATE camisetas SET

        Equipo='$equipo',
        Liga='$liga',
        Año='$anio',
        Talle='$talle',
        Precio='$precio',
        Imagen='$nombreImagen'

        WHERE id=$id");

    }
    else
    {

        mysqli_query($conexion,

        "UPDATE camisetas SET

        Equipo='$equipo',
        Liga='$liga',
        Año='$anio',
        Talle='$talle',
        Precio='$precio'

        WHERE id=$id");

    }

    header("Location:listar.php");

}

$consulta = mysqli_query($conexion,"SELECT * FROM camisetas WHERE id=$id");

$fila = mysqli_fetch_array($consulta);

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<title>Modificar Camiseta</title>

<link rel="stylesheet" href="estilos.css">

</head>

<body>

<header>

<h1> CASACAS STORE</h1>

</header>

<h2>Modificar Camiseta</h2>

<form method="POST" enctype="multipart/form-data" class="formulario">

<label>Equipo</label>

<input
type="text"
name="equipo"
value="<?php echo $fila['Equipo']; ?>">

<label>Liga</label>

<input
type="text"
name="liga"
value="<?php echo $fila['Liga']; ?>">

<label>Año</label>

<input
type="number"
name="anio"
value="<?php echo $fila['Año']; ?>">

<label>Talle</label>

<input
type="text"
name="talle"
value="<?php echo $fila['Talle']; ?>">

<label>Precio</label>

<input
type="number"
name="precio"
value="<?php echo $fila['Precio']; ?>">

<p>

Imagen actual

</p>

<img
src="imagenes/<?php echo $fila['Imagen']; ?>"
width="180">

<br><br>

<label>Nueva Imagen</label>

<input
type="file"
name="imagen">

<br><br>

<input
type="submit"
name="guardar"
value="Guardar Cambios">

</form>

</body>

</html>
