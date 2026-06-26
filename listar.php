<?php

include("conexion.php");

if(isset($_GET['buscar']) && $_GET['buscar'] != "")
{
    $buscar = $_GET['buscar'];

    $consulta = mysqli_query($conexion,
    "SELECT * FROM camisetas
    WHERE Equipo LIKE '%$buscar%'
    OR Liga LIKE '%$buscar%'
    ORDER BY Equipo");
}
else
{
    $consulta = mysqli_query($conexion,
    "SELECT * FROM camisetas
    ORDER BY Equipo");
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Catálogo - Casacas Store</title>

<link rel="stylesheet" href="estilos.css">

</head>

<body>

<header>

<h1>⚽ CASACAS STORE</h1>

<nav>

<a href="index.php">Inicio</a>
<a href="argentina.php">Argentina</a>
<a href="boca.php">Boca</a>
<a href="sanmiguel.php">San Miguel</a>
<a href="internacionales.php">Internacionales</a>
<a href="agregar.html">Agregar</a>

</nav>

</header>


<h2>Catálogo Completo</h2>

<form method="GET" class="buscador">

<input
type="text"
name="buscar"
placeholder="Buscar por equipo o liga">

<input
type="submit"
value="Buscar">

</form>

<table>

<tr>

<th>ID</th>
<th>Imagen</th>
<th>Equipo</th>
<th>Liga</th>
<th>Año</th>
<th>Talle</th>
<th>Precio</th>
<th>Modificar</th>
<th>Borrar</th>

</tr>

<?php

while($fila=mysqli_fetch_array($consulta))
{

?>

<tr>

<td><?php echo $fila['id']; ?></td>

<td>

<img
src="imagenes/<?php echo $fila['Imagen']; ?>"
width="80">

</td>

<td><?php echo $fila['Equipo']; ?></td>

<td><?php echo $fila['Liga']; ?></td>

<td><?php echo $fila['Año']; ?></td>

<td><?php echo $fila['Talle']; ?></td>

<td>$<?php echo number_format($fila['Precio'],0,",","."); ?></td>

<td>

  <a class="modificar" href="modificar.php?id=<?php echo $fila['id']; ?>">
   Modificar
  </a>

</td>

<td>

  <a class="borrar"
  href="borrar.php?id=<?php echo $fila['id']; ?>"
  onclick="return confirm('¿Eliminar esta camiseta?')">
   Eliminar
  </a>
</td>

</tr>

<?php

}

?>

</table>

</body>

</html>
