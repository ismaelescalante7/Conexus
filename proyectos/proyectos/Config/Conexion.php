<?php

// $server = "localhost";
$server = "127.0.0.1";
$user = "imer1319";
$pass = "";
$db = "proyectos";

$conexion = mysqli_connect($server, $user, $pass, $db);
$conexion->set_charset("utf8");

if (!$conexion) {

    echo "Error: No se pudo conectar a MySQL. Error " . mysqli_connect_errno() . " : " . mysqli_connect_error() . PHP_EOL;
    die;
}