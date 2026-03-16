<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ver Respuestas</title>
    <link rel="stylesheet" href="../css/style_admin.css">
</head>
<body>
    <div class="galaxia"></div>
    <div class="luna"></div>
    <div class="meteoritos">
        <div class="meteorito"></div>
        <div class="meteorito"></div>
        <div class="meteorito"></div>
    </div>
    <div class="app">
        <?php
        include("../includes/conexion.php");

        $sql = "SELECT * FROM respuestas ORDER BY id DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            echo "<h1>Respuestas Recibidas ❤️</h1>";
            while($row = $result->fetch_assoc()) {
                echo "<div class='respuesta'>";
                echo "<h2>" . htmlspecialchars($row['nombre']) . "</h2>";
                echo "<p><strong>1. ¿Te parezco alguien interesante?</strong> " . htmlspecialchars($row['p1']) . "</p>";
                echo "<p><strong>2. ¿Te gusta hablar conmigo?</strong> " . htmlspecialchars($row['p2']) . "</p>";
                echo "<p><strong>3. ¿Crees que podríamos llevarnos bien?</strong> " . htmlspecialchars($row['p3']) . "</p>";
                echo "<p><strong>4. ¿Te gustaría salir conmigo?</strong> " . htmlspecialchars($row['p4']) . "</p>";
                echo "<p><strong>5. ¿Te gusta mi forma de ser?</strong> " . htmlspecialchars($row['p5']) . "</p>";
                echo "<p><strong>6. ¿Te gustaría conocernos más?</strong> " . htmlspecialchars($row['p6']) . "</p>";
                echo "<p><strong>7. ¿Aceptarías una cita conmigo?</strong> " . htmlspecialchars($row['p7']) . "</p>";
                echo "<p><strong>8. ¿Crees que podríamos tener algo bonito?</strong> " . htmlspecialchars($row['p8']) . "</p>";
                echo "<p><strong>9. ¿Te gusta cuando te hago reír?</strong> " . htmlspecialchars($row['p9']) . "</p>";
                echo "<p><strong>10. ¿Qué piensas de mí?</strong> " . htmlspecialchars($row['p10']) . "</p>";
                if (!empty($row['mensaje'])) {
                    echo "<p><strong>Mensaje adicional:</strong> " . htmlspecialchars($row['mensaje']) . "</p>";
                }
                echo "</div>";
            }
        } else {
            echo "<h1>No hay respuestas aún.</h1>";
        }

        $conn->close();
        ?>
    </div>
</body>
</html></content>
<filePath>c:\xampp\htdocs\sorpresa_app\ver_respuestas.php