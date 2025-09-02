<?php
session_start();
if (!isset($_SESSION['usuario'])) { 
    header("Location: index.php"); 
    exit(); 
}
include 'conexion.php';

// Obtener información del usuario actual
$usuario_actual = $_SESSION['usuario'];
$sql = "SELECT * FROM usuarios WHERE usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $usuario_actual);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();

// Actualizar perfil
if (isset($_POST['actualizar_perfil'])) {
    $nombre_completo = trim($_POST['nombre_completo']);
    $email = trim($_POST['email']);
    
    $sql = "UPDATE usuarios SET nombre_completo=?, email=? WHERE usuario=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nombre_completo, $email, $usuario_actual);
    
    if ($stmt->execute()) {
        $mensaje = "✅ Perfil actualizado exitosamente";
        // Actualizar la información en la sesión
        $usuario['nombre_completo'] = $nombre_completo;
        $usuario['email'] = $email;
    } else {
        $error = "❌ Error al actualizar perfil: " . $conn->error;
    }
}

// Cambiar contraseña
if (isset($_POST['cambiar_password'])) {
    $password_actual = $_POST['password_actual'];
    $nueva_password = $_POST['nueva_password'];
    $confirmar_password = $_POST['confirmar_password'];
    
    // Verificar contraseña actual
    if (!password_verify($password_actual, $usuario['password'])) {
        $error_password = "❌ La contraseña actual es incorrecta";
    } elseif ($nueva_password !== $confirmar_password) {
        $error_password = "❌ Las contraseñas nuevas no coinciden";
    } elseif (strlen($nueva_password) < 6) {
        $error_password = "❌ La nueva contraseña debe tener al menos 6 caracteres";
    } else {
        // Hash de la nueva contraseña
        $password_hash = password_hash($nueva_password, PASSWORD_DEFAULT);
        
        $sql = "UPDATE usuarios SET password=? WHERE usuario=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $password_hash, $usuario_actual);
        
        if ($stmt->execute()) {
            $mensaje_password = "✅ Contraseña actualizada exitosamente";
        } else {
            $error_password = "❌ Error al actualizar contraseña: " . $conn->error;
        }
    }
}

// Obtener estadísticas del usuario
$stats = [];

// Total de trabajos asignados
$trabajos_sql = "SELECT COUNT(*) as total FROM trabajos WHERE empleado_id = (SELECT id FROM empleados WHERE CONCAT(apellido, ', ', nombre) LIKE ?)";
$stmt = $conn->prepare($trabajos_sql);
$nombre_completo_like = "%" . $usuario['nombre_completo'] . "%";
$stmt->bind_param("s", $nombre_completo_like);
$stmt->execute();
$trabajos_result = $stmt->get_result();
$stats['trabajos'] = $trabajos_result->fetch_assoc()['total'] ?? 0;

// Trabajos completados
$completados_sql = "SELECT COUNT(*) as total FROM trabajos WHERE empleado_id = (SELECT id FROM empleados WHERE CONCAT(apellido, ', ', nombre) LIKE ?) AND estado = 'completado'";
$stmt = $conn->prepare($completados_sql);
$stmt->bind_param("s", $nombre_completo_like);
$stmt->execute();
$completados_result = $stmt->get_result();
$stats['completados'] = $completados_result->fetch_assoc()['total'] ?? 0;

// Trabajos pendientes
$pendientes_sql = "SELECT COUNT(*) as total FROM trabajos WHERE empleado_id = (SELECT id FROM empleados WHERE CONCAT(apellido, ', ', nombre) LIKE ?) AND estado IN ('pendiente', 'en_progreso')";
$stmt = $conn->prepare($pendientes_sql);
$stmt->bind_param("s", $nombre_completo_like);
$stmt->execute();
$pendientes_result = $stmt->get_result();
$stats['pendientes'] = $pendientes_result->fetch_assoc()['total'] ?? 0;
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<main>
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-user-edit me-2"></i>Mi Perfil</h2>
            <div class="text-muted">
                <i class="fas fa-clock me-1"></i>Último acceso: <?= date('d/m/Y H:i'); ?>
            </div>
        </div>

        <!-- Mensajes de alerta -->
        <?php if (isset($mensaje)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $mensaje; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Información del perfil -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-user me-2"></i>Información Personal
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Usuario</label>
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($usuario['usuario']); ?>" readonly>
                                    <small class="text-muted">El nombre de usuario no se puede cambiar</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Rol</label>
                                    <input type="text" class="form-control" value="<?= ucfirst($usuario['rol']); ?>" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Nombre Completo *</label>
                                    <input type="text" name="nombre_completo" class="form-control" value="<?= htmlspecialchars($usuario['nombre_completo']); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email *</label>
                                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($usuario['email']); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Fecha de Creación</label>
                                    <input type="text" class="form-control" value="<?= date('d/m/Y H:i', strtotime($usuario['fecha_creacion'])); ?>" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Estado</label>
                                    <input type="text" class="form-control" value="<?= $usuario['activo'] ? 'Activo' : 'Inactivo'; ?>" readonly>
                                </div>
                                <div class="col-12">
                                    <button type="submit" name="actualizar_perfil" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Actualizar Perfil
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Cambiar contraseña -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-key me-2"></i>Cambiar Contraseña
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if (isset($mensaje_password)): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?php echo $mensaje_password; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (isset($error_password)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?php echo $error_password; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label">Contraseña Actual *</label>
                                    <input type="password" name="password_actual" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Nueva Contraseña *</label>
                                    <input type="password" name="nueva_password" class="form-control" required minlength="6">
                                    <small class="text-muted">Mínimo 6 caracteres</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Confirmar Nueva Contraseña *</label>
                                    <input type="password" name="confirmar_password" class="form-control" required minlength="6">
                                </div>
                                <div class="col-12">
                                    <button type="submit" name="cambiar_password" class="btn btn-warning">
                                        <i class="fas fa-key me-2"></i>Cambiar Contraseña
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Estadísticas y sidebar -->
            <div class="col-md-4">
                <!-- Tarjeta de información -->
                <div class="card mb-4">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-user-circle fa-4x text-primary"></i>
                        </div>
                        <h5 class="card-title"><?= htmlspecialchars($usuario['nombre_completo']); ?></h5>
                        <p class="text-muted">@<?= htmlspecialchars($usuario['usuario']); ?></p>
                        <span class="badge bg-<?= $usuario['rol'] == 'admin' ? 'danger' : ($usuario['rol'] == 'supervisor' ? 'warning' : 'info'); ?>">
                            <?= ucfirst($usuario['rol']); ?>
                        </span>
                    </div>
                </div>

                <!-- Estadísticas -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="card-title mb-0">
                            <i class="fas fa-chart-bar me-2"></i>Mis Estadísticas
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-4">
                                <div class="border-end">
                                    <h4 class="text-primary"><?= $stats['trabajos']; ?></h4>
                                    <small class="text-muted">Total</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="border-end">
                                    <h4 class="text-success"><?= $stats['completados']; ?></h4>
                                    <small class="text-muted">Completados</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <h4 class="text-warning"><?= $stats['pendientes']; ?></h4>
                                <small class="text-muted">Pendientes</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Acciones rápidas -->
                <div class="card">
                    <div class="card-header">
                        <h6 class="card-title mb-0">
                            <i class="fas fa-bolt me-2"></i>Acciones Rápidas
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="dashboard.php" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-home me-2"></i>Ir al Dashboard
                            </a>
                            <a href="trabajos.php" class="btn btn-outline-info btn-sm">
                                <i class="fas fa-tasks me-2"></i>Ver Mis Trabajos
                            </a>
                            <a href="config.php" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-cog me-2"></i>Configuración
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
// Validación de contraseñas
document.querySelector('form[name="cambiar_password"]').addEventListener('submit', function(e) {
    const nueva = document.querySelector('input[name="nueva_password"]').value;
    const confirmar = document.querySelector('input[name="confirmar_password"]').value;
    
    if (nueva !== confirmar) {
        e.preventDefault();
        alert('Las contraseñas nuevas no coinciden');
        return false;
    }
    
    if (nueva.length < 6) {
        e.preventDefault();
        alert('La nueva contraseña debe tener al menos 6 caracteres');
        return false;
    }
});

// Auto-hide de alertas después de 5 segundos
setTimeout(function() {
    const alertas = document.querySelectorAll('.alert');
    alertas.forEach(function(alerta) {
        const bsAlert = new bootstrap.Alert(alerta);
        bsAlert.close();
    });
}, 5000);
</script>

<?php include 'includes/footer.php'; ?>
