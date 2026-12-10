<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Limpiamos nombre y apellido
    $nombre = htmlspecialchars(trim($_POST['nombre']));
    $apellido = htmlspecialchars(trim($_POST['apellido']));

    // Preguntas de opción única (radio)
    $p1 = isset($_POST['p1']) ? htmlspecialchars($_POST['p1']) : '';
    $p3 = isset($_POST['p3']) ? htmlspecialchars($_POST['p3']) : '';
    $p5 = isset($_POST['p5']) ? htmlspecialchars($_POST['p5']) : '';
    $p7 = isset($_POST['p7']) ? htmlspecialchars($_POST['p7']) : '';
    $p8 = isset($_POST['p8']) ? htmlspecialchars($_POST['p8']) : '';
    $p10 = isset($_POST['p10']) ? htmlspecialchars($_POST['p10']) : '';

    // Preguntas de opción múltiple (checkboxes -> se unen con comas)
    $p2 = isset($_POST['p2']) ? htmlspecialchars(implode(", ", $_POST['p2'])) : 'Ninguna';
    $p4 = isset($_POST['p4']) ? htmlspecialchars(implode(", ", $_POST['p4'])) : 'Ninguna';
    $p6 = isset($_POST['p6']) ? htmlspecialchars(implode(", ", $_POST['p6'])) : 'Ninguna';
    $p9 = isset($_POST['p9']) ? htmlspecialchars(implode(", ", $_POST['p9'])) : 'Ninguna';

    try {
        $sql = "INSERT INTO formulario 
                (nombre, apellido, pregunta1, pregunta2, pregunta3, pregunta4, pregunta5, pregunta6, pregunta7, pregunta8, pregunta9, pregunta10) 
                VALUES 
                (:nombre, :apellido, :p1, :p2, :p3, :p4, :p5, :p6, :p7, :p8, :p9, :p10)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nombre' => $nombre,
            ':apellido' => $apellido,
            ':p1' => $p1, ':p2' => $p2, ':p3' => $p3, ':p4' => $p4, ':p5' => $p5,
            ':p6' => $p6, ':p7' => $p7, ':p8' => $p8, ':p9' => $p9, ':p10' => $p10
        ]);

        echo "<!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Encuesta Guardada</title>
            <link rel='stylesheet' href='estilos.css'>
        </head>
        <body>
            <header>
                <h1>¡Gracias por participar, $nombre!</h1>
                <p>Tus respuestas se han registrado correctamente en el CBTis 49.</p>
            </header>
            <main>
                <section>
                    <h2>Encuesta enviada con éxito</h2>
                    <p>Tu opinión nos ayuda a construir un ambiente escolar más seguro y libre de acoso.</p>
                    <br>
                    <a href='index.php'>← Regresar al inicio</a>
                </section>
            </main>
        </body>
        </html>";
    } catch (PDOException $e) {
        echo "Error al guardar la encuesta. Verifica la conexión con la base de datos.";
    }
} else {
    header("Location: index.php");
    exit();
}
?>