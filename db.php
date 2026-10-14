<?php
//AYUDA A DEFINIR LA DIRECCION DEL SERVIDOR DE LA BD LOCAL
$host = "localhost";
//ES EL NOMBRE EXACTO DE LA BD QUE CREAMOS EN PHPMYADMIN
$dbname = "prevencion_bullying";
// ES EL USUARIO POR DEFECTO QUE USA XAMPP EN ENTORNO LOCAL
$user = "root";
//CONTRASEÑA DEL USUARIO
$password = ""; // Configuración local común de XAMPP; no usar así en producción.

try {
    //ABRIR LA CONEXION A LA BD USANDO PDO (PHP DATA OBJECTS) CON SOPORTE PARA CARACTERES ESPECIALES
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    // No mostrar detalles internos de la base de datos al visitante
    //SI LA CONEXION FALLA, SE INTERRUMPE LA EJECUCION Y MUESTRA UN MENSAJE SEGURO AL USUARIO 
    exit("No fue posible conectar con la base de datos.");
}
?>
