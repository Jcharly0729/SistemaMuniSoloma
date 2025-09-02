<?php
$host = "localhost";
$user = "root";  // tu usuario de phpMyAdmin
$pass = "";      // tu contraseña de phpMyAdmin (en XAMPP suele estar vacío)
$db   = "sistema_muni";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("❌ Error de conexión: " . $conn->connect_error);
}
?>