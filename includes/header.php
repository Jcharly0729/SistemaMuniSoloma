<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Municipal Soloma</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }

        /* ============================
           Sidebar Azul Municipal
        ============================ */
        .sidebar {
            width: 260px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            background-color: #0044cc !important; /* Azul municipal */
            color: white !important;
            padding-top: 20px;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            z-index: 1000;
        }

        .sidebar .brand {
            padding: 0 20px;
            margin-bottom: 30px;
            font-weight: 700;
            font-size: 1.2rem;
            text-align: center;
            border-bottom: 2px solid rgba(255,255,255,0.2);
            padding-bottom: 15px;
            color: white !important;
        }

        .sidebar a {
            display: block;
            color: white !important;
            padding: 12px 20px;
            text-decoration: none;
            transition: all 0.3s ease;
            border-radius: 0 25px 25px 0;
            margin: 5px 0;
        }

        .sidebar a:hover {
            background-color: #003399 !important; /* Azul más oscuro al hover */
            transform: translateX(5px);
            text-decoration: none;
            color: white !important;
        }

        .sidebar a.active {
            background-color: #002266 !important; /* Azul más intenso para activo */
            border-left: 4px solid #fff;
            color: white !important;
        }

        .sidebar a i {
            color: white !important;
        }

        .sidebar .sidebar-footer {
            margin-top: auto;
            padding: 1rem 1.5rem;
        }

        .sidebar .sidebar-footer a {
            color: #ff4d4d !important; /* Rojo para cerrar sesión */
        }

        .sidebar .sidebar-footer a:hover {
            color: #ff1a1a !important;
        }

        main {
            margin-left: 260px;
            padding: 20px;
            min-height: 100vh;
        }

        /* Navbar superior */
        .navbar {
            background-color: #e6f0ff !important; /* Azul muy claro tipo institucional */
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .navbar .navbar-brand {
            color: #0044cc !important; /* Azul oscuro */
        }

        .navbar .nav-link, 
        .navbar .nav-link i {
            color: #0044cc !important;
        }

        .navbar .nav-link:hover {
            color: #002266 !important;
        }

        /* Tarjetas */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>
    <!-- Navbar superior -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <span class="navbar-brand fw-bold text-primary">
                <i class="fas fa-city me-2"></i> 
            </span>
            <div class="navbar-nav ms-auto">
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle me-1"></i>
                        <?php echo isset($_SESSION['usuario']) ? htmlspecialchars($_SESSION['usuario']) : 'Usuario'; ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="perfil.php"><i class="fas fa-user me-2"></i>Mi Perfil</a></li>
                        <li><a class="dropdown-item" href="config.php"><i class="fas fa-cog me-2"></i>Configuración</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
