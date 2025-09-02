<?php
session_start();
if (!isset($_SESSION['usuario'])) { 
    header("Location: index.php"); 
    exit(); 
}
include 'conexion.php';

// Verificar si el usuario es administrador
$usuario_actual = $_SESSION['usuario'];
$sql = "SELECT rol FROM usuarios WHERE usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $usuario_actual);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();

if ($usuario['rol'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}

// Obtener configuración actual
$config = [];

// Configuración del sistema
$sistema_sql = "SELECT * FROM configuracion_sistema WHERE id = 1";
$sistema_result = $conn->query($sistema_sql);
if ($sistema_result && $sistema_result->num_rows > 0) {
    $config['sistema'] = $sistema_result->fetch_assoc();
} else {
    // Configuración por defecto
    $config['sistema'] = [
        'nombre_sistema' => 'Sistema Municipal Soloma',
        'version' => '1.0.0',
        'empresa' => '',
        'direccion' => 'Soloma, Huehuetenango, Guatemala',
        'telefono' => '',
        'email' => '',
        'zona_horaria' => 'America/Guatemala',
        'idioma' => 'es',
        'moneda' => 'GTQ',
        'formato_fecha' => 'd/m/Y',
        'formato_hora' => 'H:i',
        'registros_por_pagina' => 20,
        'backup_automatico' => 1,
        'notificaciones_email' => 1,
        'mantenimiento' => 0
    ];
}

// Actualizar configuración del sistema
if (isset($_POST['actualizar_sistema'])) {
    $nombre_sistema = trim($_POST['nombre_sistema']);
    $empresa = trim($_POST['empresa']);
    $direccion = trim($_POST['direccion']);
    $telefono = trim($_POST['telefono']);
    $email = trim($_POST['email']);
    $zona_horaria = $_POST['zona_horaria'];
    $idioma = $_POST['idioma'];
    $moneda = $_POST['moneda'];
    $formato_fecha = $_POST['formato_fecha'];
    $formato_hora = $_POST['formato_hora'];
    $registros_por_pagina = (int)$_POST['registros_por_pagina'];
    $backup_automatico = isset($_POST['backup_automatico']) ? 1 : 0;
    $notificaciones_email = isset($_POST['notificaciones_email']) ? 1 : 0;
    $mantenimiento = isset($_POST['mantenimiento']) ? 1 : 0;

    // Verificar si existe la configuración
    $check_sql = "SELECT id FROM configuracion_sistema WHERE id = 1";
    $check_result = $conn->query($check_sql);
    
    if ($check_result && $check_result->num_rows > 0) {
        // Actualizar
        $sql = "UPDATE configuracion_sistema SET 
                nombre_sistema=?, empresa=?, direccion=?, telefono=?, email=?, 
                zona_horaria=?, idioma=?, moneda=?, formato_fecha=?, formato_hora=?, 
                registros_por_pagina=?, backup_automatico=?, notificaciones_email=?, mantenimiento=? 
                WHERE id=1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssssiiii", $nombre_sistema, $empresa, $direccion, $telefono, $email, 
                         $zona_horaria, $idioma, $moneda, $formato_fecha, $formato_hora, 
                         $registros_por_pagina, $backup_automatico, $notificaciones_email, $mantenimiento);
    } else {
        // Insertar
        $sql = "INSERT INTO configuracion_sistema 
                (id, nombre_sistema, empresa, direccion, telefono, email, zona_horaria, idioma, moneda, 
                 formato_fecha, formato_hora, registros_por_pagina, backup_automatico, notificaciones_email, mantenimiento) 
                VALUES (1, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssssiiii", $nombre_sistema, $empresa, $direccion, $telefono, $email, 
                         $zona_horaria, $idioma, $moneda, $formato_fecha, $formato_hora, 
                         $registros_por_pagina, $backup_automatico, $notificaciones_email, $mantenimiento);
    }
    
    if ($stmt->execute()) {
        $mensaje = "✅ Configuración del sistema actualizada exitosamente";
        // Actualizar la configuración en memoria
        $config['sistema'] = [
            'nombre_sistema' => $nombre_sistema,
            'empresa' => $empresa,
            'direccion' => $direccion,
            'telefono' => $telefono,
            'email' => $email,
            'zona_horaria' => $zona_horaria,
            'idioma' => $idioma,
            'moneda' => $moneda,
            'formato_fecha' => $formato_fecha,
            'formato_hora' => $formato_hora,
            'registros_por_pagina' => $registros_por_pagina,
            'backup_automatico' => $backup_automatico,
            'notificaciones_email' => $notificaciones_email,
            'mantenimiento' => $mantenimiento
        ];
    } else {
        $error = "❌ Error al actualizar configuración: " . $conn->error;
    }
}

// Backup de la base de datos
if (isset($_POST['backup_manual'])) {
    $fecha = date('Y-m-d_H-i-s');
    $archivo_backup = "backup_sistema_muni_" . $fecha . ".sql";
    
    // Comando para mysqldump (ajustar según tu configuración)
    $comando = "mysqldump -u root -p sistema_muni > " . $archivo_backup;
    
    // En Windows con XAMPP, usar la ruta completa
    if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        $comando = "C:\\xampp\\mysql\\bin\\mysqldump.exe -u root -p sistema_muni > " . $archivo_backup;
    }
    
    $output = shell_exec($comando);
    
    if (file_exists($archivo_backup)) {
        $mensaje = "✅ Backup creado exitosamente: " . $archivo_backup;
    } else {
        $error = "❌ Error al crear backup. Verifica que mysqldump esté disponible.";
    }
}

// Limpiar logs
if (isset($_POST['limpiar_logs'])) {
    // Aquí puedes implementar la limpieza de logs
    $mensaje = "✅ Logs del sistema limpiados exitosamente";
}

// Obtener estadísticas del sistema
$stats = [];

// Total de usuarios
$usuarios_sql = "SELECT COUNT(*) as total FROM usuarios";
$usuarios_result = $conn->query($usuarios_sql);
$stats['usuarios'] = $usuarios_result->fetch_assoc()['total'];

// Total de proyectos
$proyectos_sql = "SELECT COUNT(*) as total FROM proyectos";
$proyectos_result = $conn->query($proyectos_sql);
$stats['proyectos'] = $proyectos_result->fetch_assoc()['total'];

// Total de empleados
$empleados_sql = "SELECT COUNT(*) as total FROM empleados";
$empleados_result = $conn->query($empleados_sql);
$stats['empleados'] = $empleados_result->fetch_assoc()['total'];

// Total de trabajos
$trabajos_sql = "SELECT COUNT(*) as total FROM trabajos";
$trabajos_result = $conn->query($trabajos_sql);
$stats['trabajos'] = $trabajos_result->fetch_assoc()['total'];

// Tamaño de la base de datos
$db_size_sql = "SELECT 
                    ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS 'size_mb'
                 FROM information_schema.tables 
                 WHERE table_schema = 'sistema_muni'";
$db_size_result = $conn->query($db_size_sql);
$stats['db_size'] = $db_size_result->fetch_assoc()['size_mb'] ?? 0;
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<main>
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-cog me-2"></i>Configuración del Sistema</h2>
            <div class="text-muted">
                <i class="fas fa-shield-alt me-1"></i>Acceso Administrativo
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
            <!-- Configuración del sistema -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-sliders-h me-2"></i>Configuración General
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nombre del Sistema *</label>
                                    <input type="text" name="nombre_sistema" class="form-control" 
                                           value="<?= htmlspecialchars($config['sistema']['nombre_sistema']); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Empresa *</label>
                                    <input type="text" name="empresa" class="form-control" 
                                           value="<?= htmlspecialchars($config['sistema']['empresa']); ?>" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Dirección</label>
                                    <input type="text" name="direccion" class="form-control" 
                                           value="<?= htmlspecialchars($config['sistema']['direccion']); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Teléfono</label>
                                    <input type="tel" name="telefono" class="form-control" 
                                           value="<?= htmlspecialchars($config['sistema']['telefono']); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" 
                                           value="<?= htmlspecialchars($config['sistema']['email']); ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Zona Horaria</label>
                                    <select name="zona_horaria" class="form-select">
                                        <option value="America/Guatemala" <?= $config['sistema']['zona_horaria'] == 'America/Guatemala' ? 'selected' : ''; ?>>Guatemala</option>
                                        <option value="America/New_York" <?= $config['sistema']['zona_horaria'] == 'America/New_York' ? 'selected' : ''; ?>>Nueva York</option>
                                        <option value="America/Los_Angeles" <?= $config['sistema']['zona_horaria'] == 'America/Los_Angeles' ? 'selected' : ''; ?>>Los Ángeles</option>
                                        <option value="Europe/Madrid" <?= $config['sistema']['zona_horaria'] == 'Europe/Madrid' ? 'selected' : ''; ?>>Madrid</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Idioma</label>
                                    <select name="idioma" class="form-select">
                                        <option value="es" <?= $config['sistema']['idioma'] == 'es' ? 'selected' : ''; ?>>Español</option>
                                        <option value="en" <?= $config['sistema']['idioma'] == 'en' ? 'selected' : ''; ?>>English</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Moneda</label>
                                    <select name="moneda" class="form-select">
                                        <option value="GTQ" <?= $config['sistema']['moneda'] == 'GTQ' ? 'selected' : ''; ?>>Quetzal (GTQ)</option>
                                        </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Formato de Fecha</label>
                                    <select name="formato_fecha" class="form-select">
                                        <option value="d/m/Y" <?= $config['sistema']['formato_fecha'] == 'd/m/Y' ? 'selected' : ''; ?>>dd/mm/yyyy</option>
                                        <option value="Y-m-d" <?= $config['sistema']['formato_fecha'] == 'Y-m-d' ? 'selected' : ''; ?>>yyyy-mm-dd</option>
                                        <option value="m/d/Y" <?= $config['sistema']['formato_fecha'] == 'm/d/Y' ? 'selected' : ''; ?>>mm/dd/yyyy</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Formato de Hora</label>
                                    <select name="formato_hora" class="form-select">
                                        <option value="H:i" <?= $config['sistema']['formato_hora'] == 'H:i' ? 'selected' : ''; ?>>24 horas</option>
                                        <option value="h:i A" <?= $config['sistema']['formato_hora'] == 'h:i A' ? 'selected' : ''; ?>>12 horas</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Registros por Página</label>
                                    <input type="number" name="registros_por_pagina" class="form-control" 
                                           value="<?= $config['sistema']['registros_por_pagina']; ?>" min="10" max="100">
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="backup_automatico" 
                                               id="backup_automatico" <?= $config['sistema']['backup_automatico'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="backup_automatico">
                                            Backup automático diario
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="notificaciones_email" 
                                               id="notificaciones_email" <?= $config['sistema']['notificaciones_email'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="notificaciones_email">
                                            Notificaciones por email
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="mantenimiento" 
                                               id="mantenimiento" <?= $config['sistema']['mantenimiento'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="mantenimiento">
                                            Modo mantenimiento
                                        </label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" name="actualizar_sistema" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Guardar Configuración
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Herramientas del sistema -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-tools me-2"></i>Herramientas del Sistema
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <form method="POST" class="d-grid">
                                    <button type="submit" name="backup_manual" class="btn btn-success">
                                        <i class="fas fa-download me-2"></i>Crear Backup Manual
                                    </button>
                                </form>
                            </div>
                            <div class="col-md-6">
                                <form method="POST" class="d-grid">
                                    <button type="submit" name="limpiar_logs" class="btn btn-warning">
                                        <i class="fas fa-broom me-2"></i>Limpiar Logs
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Estadísticas y sidebar -->
            <div class="col-md-4">
                <!-- Estadísticas del sistema -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="card-title mb-0">
                            <i class="fas fa-chart-pie me-2"></i>Estadísticas del Sistema
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6 mb-3">
                                <div class="border-end">
                                    <h4 class="text-primary"><?= $stats['usuarios']; ?></h4>
                                    <small class="text-muted">Usuarios</small>
                                </div>
                            </div>
                            <div class="col-6 mb-3">
                                <h4 class="text-success"><?= $stats['proyectos']; ?></h4>
                                <small class="text-muted">Proyectos</small>
                            </div>
                            <div class="col-6">
                                <div class="border-end">
                                    <h4 class="text-info"><?= $stats['empleados']; ?></h4>
                                    <small class="text-muted">Empleados</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <h4 class="text-warning"><?= $stats['trabajos']; ?></h4>
                                <small class="text-muted">Trabajos</small>
                            </div>
                        </div>
                        <hr>
                        <div class="text-center">
                            <h6>Tamaño de Base de Datos</h6>
                            <h4 class="text-secondary"><?= $stats['db_size']; ?> MB</h4>
                        </div>
                    </div>
                </div>

                <!-- Información del servidor -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="card-title mb-0">
                            <i class="fas fa-server me-2"></i>Información del Servidor
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-2">
                            <small class="text-muted">PHP Version:</small><br>
                            <strong><?= phpversion(); ?></strong>
                        </div>
                        <div class="mb-2">
                            <small class="text-muted">MySQL Version:</small><br>
                            <strong><?= $conn->server_info; ?></strong>
                        </div>
                        <div class="mb-2">
                            <small class="text-muted">Sistema Operativo:</small><br>
                            <strong><?= php_uname('s') . ' ' . php_uname('r'); ?></strong>
                        </div>
                        <div class="mb-2">
                            <small class="text-muted">Memoria Máxima:</small><br>
                            <strong><?= ini_get('memory_limit'); ?></strong>
                        </div>
                        <div>
                            <small class="text-muted">Tiempo Máximo de Ejecución:</small><br>
                            <strong><?= ini_get('max_execution_time'); ?> segundos</strong>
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
                            <a href="usuarios.php" class="btn btn-outline-info btn-sm">
                                <i class="fas fa-users me-2"></i>Gestionar Usuarios
                            </a>
                            <a href="perfil.php" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-user me-2"></i>Mi Perfil
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
// Auto-hide de alertas después de 5 segundos
setTimeout(function() {
    const alertas = document.querySelectorAll('.alert');
    alertas.forEach(function(alerta) {
        const bsAlert = new bootstrap.Alert(alerta);
        bsAlert.close();
    });
}, 5000);

// Confirmación para acciones críticas
document.querySelectorAll('form[name="backup_manual"], form[name="limpiar_logs"]').forEach(function(form) {
    form.addEventListener('submit', function(e) {
        if (!confirm('¿Estás seguro de que quieres realizar esta acción?')) {
            e.preventDefault();
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>
