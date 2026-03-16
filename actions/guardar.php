<?php

include("../includes/conexion.php");

$nombre = $_POST['nombre'];

$p1 = $_POST['p1'];
$p2 = $_POST['p2'];
$p3 = $_POST['p3'];
$p4 = $_POST['p4'];
$p5 = $_POST['p5'];
$p6 = $_POST['p6'];
$p7 = $_POST['p7'];
$p8 = $_POST['p8'];
$p9 = $_POST['p9'];
$p10 = $_POST['p10'];

$mensaje = $_POST['mensaje'];

$sql = "INSERT INTO respuestas (nombre, p1, p2, p3, p4, p5, p6, p7, p8, p9, p10, mensaje) VALUES ('$nombre', '$p1', '$p2', '$p3', '$p4', '$p5', '$p6', '$p7', '$p8', '$p9', '$p10', '$mensaje')";

if ($conn->query($sql) === TRUE) {
    echo "<!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='UTF-8'>
    <title>Gracias</title>
    <link rel='stylesheet' href='../css/style.css'>
</head>
<body>
    <div class='galaxia'></div>
    <div class='app'>
        <h2>Gracias por responder ❤️</h2>
        <p>Tus respuestas han sido enviadas correctamente.</p>
    </div>
    <script src='../js/script.js'></script>
</body>
</html>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();

?>