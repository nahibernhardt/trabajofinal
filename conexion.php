<?php

$conexion = mysqli_connect(
    "localhost",
    "root",
    "",
    "casacas_store"
);

if(!$conexion)
{
    die("Error al conectar con la base de datos");
}

?>
