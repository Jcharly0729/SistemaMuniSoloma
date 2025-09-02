<?php
session_start();
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST['usuario']);
    $password = trim($_POST['password']);

    // Consulta a la base de datos
    $stmt = $conn->prepare("SELECT id, usuario, password FROM usuarios WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    // Si encuentra el usuario
    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // Verifica la contraseña (si usas password_hash)
        if (password_verify($password, $row['password'])) {
            $_SESSION['usuario'] = $row['usuario'];
            header("Location: dashboard.php");
            exit();
        } else {
            $_SESSION['error'] = "❌ Contraseña incorrecta.";
            header("Location: index.php");
            exit();
        }
    } else {
        $_SESSION['error'] = "❌ Usuario no encontrado.";
        header("Location: index.php");
        exit();
    }
}
?>
