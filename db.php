<?php
$host = "localhost";
$dbname = "cfa98663_bd_clientes";
$username = "cfa98663";
$password = "HSOkYskbkdaKjSYzJrrN"; // cambia según tu entorno

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>