<?php
include("conexion.php");

$sql = "SELECT * FROM chatbot_consultas ORDER BY fecha DESC";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consultas del Chatbot</title>
</head>
<body>

<h2>Consultas recibidas del Chatbot</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Consulta</th>
        <th>Fecha</th>
    </tr>

    <?php while($fila = $resultado->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $fila['id']; ?></td>
            <td><?php echo $fila['consulta']; ?></td>
            <td><?php echo $fila['fecha']; ?></td>
        </tr>
    <?php } ?>

</table>

</body>
</html>
