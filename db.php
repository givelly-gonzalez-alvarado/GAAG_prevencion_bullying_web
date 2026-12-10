<?php
$host = "sql305.infinityfree.com";
$dbname = "if0_43254043_GAAG_prevencion_bullying22";
$user = "if0_43254043";
$password = "GivellyA220409";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit("No fue posible conectar con la base de datos remota.");
}
?>