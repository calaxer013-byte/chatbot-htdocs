<?php
/*
CONEXION MYSQL - INFINITYFREE
*/

$host = "sql210.infinityfree.com";
$usuario = "if0_41405666";
$password = "u9UlGDkODLf0P";
$basedatos = "if0_41405666_abogados";

try {

$conn = new PDO(
"mysql:host=$host;dbname=$basedatos;charset=utf8",
$usuario,
$password
);

$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch(PDOException $e){

die("Error de conexión: " . $e->getMessage());

}
?>