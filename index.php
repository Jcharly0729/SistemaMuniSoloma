<?php
session_start();

// Mostrar mensaje de error si existe
$error = "";
if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']); // Se elimina para que no quede fijo
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url("imagenes/fondo.jpg") no-repeat center center fixed; 
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card-login {
            background: rgba(255, 255, 255, 0.92); /* fondo blanco translúcido */
            border: none;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        }
        .logo {
            width: 200px;      /* ≈ 5.3 cm */
            max-height: 200px; /* ≈ 4.7 cm */
            margin-bottom: 15px;
        }
    </style>
</head>
<body class="d-flex justify-content-center align-items-center vh-100">

    <div class="card card-login p-4" style="width: 26rem;">
        <div class="text-center">
            <!-- Logotipo -->
            <img src="imagenes/logo.jpg" alt="Logo" class="logo">
        </div>

        <h3 class="text-center mb-4 fw-bold text-primary">🔑 Iniciar Sesión</h3>

        <!-- Mostrar error si hay -->
        <?php if ($error != ""): ?>
            <div class="alert alert-danger text-center">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="login_process.php" method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold">Usuario</label>
                <input type="text" name="usuario" class="form-control form-control-lg" placeholder="Ingresa tu usuario" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Contraseña</label>
                <input type="password" name="password" class="form-control form-control-lg" placeholder="Ingresa tu contraseña" required>
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill shadow">Ingresar</button>
        </form>

        <div class="text-center mt-4">
            <small class="text-muted">Sistema Municipal Soloma © 2025</small>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
