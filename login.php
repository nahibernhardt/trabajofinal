<?php

$usuario = $_POST["usuario"];
$clave = $_POST["clave"];

if($usuario == "admin" && $clave == "1234")
{
    header("Location:listar.php");
    exit();
}
else
{
    header("Location:error.html");
    exit();
}

?>
