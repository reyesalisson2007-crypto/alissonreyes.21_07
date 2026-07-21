<?php
require_once("cn.php");

$nombre = $_POST['nombre'];
$precio = $_POST['precio'];
$cantidad = $_POST['cantidad'];
$descripcion = $_POST['descripcion'];

$sql = "INSERT INTO productos (nombre,precio,cantidad,descripcion)
VALUES ('$nombre', '$precio', $cantidad', '$descripcion')";

mysqli_query($cn, $sql);
?>