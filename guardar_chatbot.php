<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $consulta = $_POST['pregunta'];

    $sql = "INSERT INTO chatbot_consultas (consulta) VALUES (?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $consulta);

    if ($stmt->execute()) {
        echo "Guardado";
    } else {
        echo "Error";
    }

    $stmt->close();
    $conn->close();
}
?>