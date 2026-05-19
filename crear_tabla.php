<?php
require 'conexion.php';

try {

echo "<h2>Creando tabla...</h2>";

$sql = "

CREATE TABLE IF NOT EXISTS contactos (

id INT AUTO_INCREMENT PRIMARY KEY,
nombre VARCHAR(100) NOT NULL,
correo VARCHAR(120) NOT NULL,
telefono VARCHAR(20),
mensaje TEXT NOT NULL,
fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP

)

";

$conn->exec($sql);

echo "Tabla creada correctamente.";

} catch (PDOException $e) {

echo "Error: " . $e->getMessage();

}
?>