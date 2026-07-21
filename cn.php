<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "caminoabelen";

$cn = mysqli_connect($host, $user, $password, $db);

if (!$cn) {
    die("no se conecto a la base de datos" );
}
?>

