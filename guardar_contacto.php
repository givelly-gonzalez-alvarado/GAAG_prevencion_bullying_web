<?php
// 1. Conecta con tu base de datos usando tu archivo db.php
require 'db.php';

// 2. Revisa si alguien presionó el botón de enviar en contacto.php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Si dejaron el nombre vacío, le pone "Anónimo" y escapa caracteres HTML
    $nombre = !empty(trim($_POST['nombre'] ?? '')) ? htmlspecialchars(trim($_POST['nombre']), ENT_QUOTES, 'UTF-8') : "Anónimo";

    // Limpia el texto del mensaje
    $mensaje = htmlspecialchars(trim($_POST['mensaje'] ?? ''), ENT_QUOTES, 'UTF-8');

    // Validación de longitud máxima en el servidor (Backend PHP)
    if (mb_strlen($nombre) > 50 || mb_strlen($mensaje) > 500) {
        die("Error: El nombre o el mensaje exceden la longitud máxima permitida.");
    }

    if (!empty($mensaje)) {
        try {
            // Guarda el nombre y el mensaje en la tabla mensajes_contacto
            $sql = "INSERT INTO mensajes_contacto (nombre, mensaje) VALUES (:nombre, :mensaje)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nombre' => $nombre,
                ':mensaje' => $mensaje
            ]);

            // Pantalla de confirmación para el usuario
            echo "<!DOCTYPE html>
            <html lang='es'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>Mensaje Enviado</title>
                <link rel='stylesheet' href='estilos.css'>
            </head>
            <body>
                <header>
                    <h1>¡Mensaje Recibido!</h1>
                    <p>Gracias por confiar en nosotros y no quedarte callado.</p>
                </header>
                <main>
                    <section>
                        <h2>Tu reporte ha sido registrado de forma segura</h2>
                        <p><strong>Remitente:</strong> $nombre</p>
                        <p>Un orientador o tutor revisará la situación para brindar el apoyo necesario en el CBTis 49.</p>
                        <br>
                        <a href='index.php'>← Regresar a la página principal</a>
                    </section>
                </main>
            </body>
            </html>";
        } catch (PDOException $e) {
            echo "Ocurrió un error al guardar tu mensaje. Inténtalo de nuevo.";
        }
    } else {
        echo "Por favor escribe un mensaje antes de enviar. <a href='contacto.php'>Volver</a>";
    }
} else {
    header("Location: contacto.php");
    exit();
}
?>