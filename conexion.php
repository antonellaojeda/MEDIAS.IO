<?php
$dsn = "mysql:host=localhost;dbname=tienda;charset=utf8";
$usuario = "root";
$contraseña = "";

try {
    $base = new PDO($dsn, $usuario, $contraseña);
    $base->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>
