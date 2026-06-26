<?php

include("conexion.php");

$consulta = mysqli_query($conexion,
"SELECT * FROM camisetas
WHERE Equipo<>'Argentina'
AND Equipo<>'Boca'
AND Equipo<>'San Miguel'
ORDER BY Equipo");

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Internacionales - Casacas Store</title>

<link rel="stylesheet" href="estilos.css">

</head>

<body>

<header>

<h1> CASACAS STORE</h1>

<nav>

<a href="index.php">Inicio</a>
<a href="argentina.php">Argentina</a>
<a href="boca.php">Boca</a>
<a href="sanmiguel.php">San Miguel</a>
<a href="internacionales.php">Internacionales</a>
<a href="listar.php">Catálogo</a>

</nav>

</header>

<h2> Camisetas Internacionales</h2>

<div class="contenedor">

<?php
while($fila=mysqli_fetch_array($consulta))
{
?>

<div class="producto">

<img src="imagenes/<?php echo $fila['Imagen']; ?>">

<h3><?php echo $fila['Equipo']; ?></h3>

<p><strong>Liga:</strong> <?php echo $fila['Liga']; ?></p>

<p><strong>Año:</strong> <?php echo $fila['Año']; ?></p>

<p><strong>Talle:</strong> <?php echo $fila['Talle']; ?></p>

<p><strong>$<?php echo number_format($fila['Precio'],0,",","."); ?></strong></p>

<a href="comprar.php?id=<?php echo $fila['id']; ?>" class="comprar">
     Comprar
</a>
</div>

<?php
}
?>

</div>

<footer>

<p>Casacas Store © 2026</p>

</footer>

</body>

</html>
