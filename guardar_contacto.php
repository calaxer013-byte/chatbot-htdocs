<?php
require 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

$nombre   = trim($_POST['nombre'] ?? '');
$correo   = trim($_POST['correo'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');
$mensaje  = trim($_POST['mensaje'] ?? '');

if (empty($nombre) || empty($correo) || empty($mensaje)) {

header("Location: index.php?error=campos_vacios");
exit();

}

if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {

header("Location: index.php?error=correo_invalido");
exit();

}

try {

$sql = "INSERT INTO contactos (nombre, correo, telefono, mensaje)
VALUES (:nombre, :correo, :telefono, :mensaje)";

$stmt = $conn->prepare($sql);

$stmt->execute([
':nombre' => $nombre,
':correo' => $correo,
':telefono' => $telefono,
':mensaje' => $mensaje
]);

header("Location: index.php?success=1");

} catch (PDOException $e) {

echo "Error al guardar: " . $e->getMessage();

}

}
?>