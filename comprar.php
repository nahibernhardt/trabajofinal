<?php

include("conexion.php");

$id = $_GET["id"];

$consulta = mysqli_query($conexion,
"SELECT * FROM camisetas WHERE id=$id");

$fila = mysqli_fetch_array($consulta);

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<title>Comprar</title>

<link rel="stylesheet" href="estilos.css">

</head>

<body>

<header>

<h1> CASACAS STORE</h1>

</header>

<div class="formulario">

<h2>Resumen de Compra</h2>

<img src="imagenes/<?php echo $fila['Imagen']; ?>" width="250">

<h3><?php echo $fila['Equipo']; ?></h3>

<p><strong>Liga:</strong> <?php echo $fila['Liga']; ?></p>

<p><strong>Año:</strong> <?php echo $fila['Año']; ?></p>

<p><strong>Talle:</strong> <?php echo $fila['Talle']; ?></p>

<h2>$<?php echo number_format($fila['Precio'],0,",","."); ?></h2>

<br>

<button onclick="alert('¡Gracias por comprar en Casacas Store!')">
Confirmar Compra
</button>

<br><br>

<a href="index.php" class="boton">
Volver al Inicio
</a>

</div>

</body>

</html>
