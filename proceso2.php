<?php
require_once("cn.php");

$cliente = $_POST['cliente'];
$nit = $_POST['nit'];
$fecha_compra = $_POST['fecha_compra'];
$id_compra = $_POST['id_compra'];

$sql = "INSERT INTO productos (cliente,nit,fecha_compra,id_compra)
VALUES ('$cliente', '$nit', '$fecha_compra', '$id_compra')";

mysqli_query($cn, $sql);
?>
