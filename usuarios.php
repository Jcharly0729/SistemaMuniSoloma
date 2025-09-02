<?php
session_start();
if (!isset($_SESSION['usuario'])) { 
    header("Location: index.php"); 
    exit(); 
}
include 'conexion.php';

// Insertar usuario nuevo
if (isset($_POST['agregar'])) {
    $usuario = trim($_POST['usuario']);
    $password = trim($_POST['password']);
    $nombre_completo = trim($_POST['nombre_completo']);
    $email = trim($_POST['email']);
    $rol = $_POST['rol'];
    $activo = isset($_POST['activo']) ? 1 : 0;

    // Verificar si el usuario ya existe
    $check = $conn->prepare("SELECT id FROM usuarios WHERE usuario = ?");
    $check->bind_param("s", $usuario);
    $check->execute();
    
    if ($check->get_result()->num_rows > 0) {
        $error = "❌ El nombre de usuario ya existe";
    } else {
        // Hash de la contraseña
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO usuarios (usuario, password, nombre_completo, email, rol, activo, fecha_creacion) 
                VALUES (?, ?, ?, ?, ?, ?, NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssi", $usuario, $password_hash, $nombre_completo, $email, $rol, $activo);
        
        if ($stmt->execute()) {
            $mensaje = "✅ Usuario agregado exitosamente";
        } else {
            $error = "❌ Error al agregar usuario: " . $conn->error;
        }
    }
}

// Actualizar usuario
if (isset($_POST['editar'])) {
    $id = $_POST['id'];
    $usuario = trim($_POST['usuario']);
    $nombre_completo = trim($_POST['nombre_completo']);
    $email = trim($_POST['email']);
    $rol = $_POST['rol'];
    $activo = isset($_POST['activo']) ? 1 : 0;

    $sql = "UPDATE usuarios SET usuario=?, nombre_completo=?, email=?, rol=?, activo=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssii", $usuario, $nombre_completo, $email, $rol, $activo, $id);
    
    if ($stmt->execute()) {
        $mensaje = "✅ Usuario actualizado exitosamente";
    } else {
        $error = "❌ Error al actualizar usuario: " . $conn->error;
    }
}

// Cambiar contraseña
if (isset($_POST['cambiar_password'])) {
    $id = $_POST['id'];
    $nueva_password = trim($_POST['nueva_password']);
    
    if (strlen($nueva_password) >= 6) {
        $password_hash = password_hash($nueva_password, PASSWORD_DEFAULT);
        
        $sql = "UPDATE usuarios SET password=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $password_hash, $id);
        
        if ($stmt->execute()) {
            $mensaje = "✅ Contraseña actualizada exitosamente";
        } else {
            $error = "❌ Error al actualizar contraseña: " . $conn->error;
        }
    } else {
        $error = "❌ La contraseña debe tener al menos 6 caracteres";
    }
}

// Eliminar usuario
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    
    // No permitir eliminar el usuario actual
    if ($id == $_SESSION['usuario_id']) {
        $error = "❌ No puedes eliminar tu propio usuario";
    } else {
        $sql = "DELETE FROM usuarios WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $mensaje = "✅ Usuario eliminado exitosamente";
        } else {
            $error = "❌ Error al eliminar usuario: " . $conn->error;
        }
    }
}

// Obtener usuarios
$result = $conn->query("SELECT * FROM usuarios ORDER BY fecha_creacion DESC");
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<main>
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-user-cog me-2"></i>Gestión de Usuarios</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#usuarioModal">
                <i class="fas fa-plus me-2"></i>Nuevo Usuario
            </button>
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

        <!-- Tabla de usuarios -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Usuario</th>
                                <th>Nombre Completo</th>
                                <th>Email</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th>Fecha Creación</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result && $result->num_rows > 0): ?>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $row['id']; ?></td>
                                        <td>
                                            <strong><?= htmlspecialchars($row['usuario']); ?></strong>
                                            <?php if ($row['usuario'] == $_SESSION['usuario']): ?>
                                                <span class="badge bg-success ms-2">Tú</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlspecialchars($row['nombre_completo']); ?></td>
                                        <td><?= htmlspecialchars($row['email']); ?></td>
                                        <td>
                                            <?php
                                            $rol_colors = [
                                                'admin' => 'danger',
                                                'supervisor' => 'warning',
                                                'usuario' => 'info'
                                            ];
                                            $rol_color = $rol_colors[$row['rol']] ?? 'secondary';
                                            ?>
                                            <span class="badge bg-<?= $rol_color; ?>">
                                                <?= ucfirst($row['rol']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($row['activo']): ?>
                                                <span class="badge bg-success">Activo</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Inactivo</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= date('d/m/Y H:i', strtotime($row['fecha_creacion'])); ?></td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button class="btn btn-sm btn-primary" onclick="editarUsuario(<?= htmlspecialchars(json_encode($row)); ?>)">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-warning" onclick="cambiarPassword(<?= $row['id']; ?>)">
                                                    <i class="fas fa-key"></i>
                                                </button>
                                                <?php if ($row['usuario'] != $_SESSION['usuario']): ?>
                                                    <a href="?eliminar=<?= $row['id']; ?>" class="btn btn-sm btn-danger" 
                                                       onclick="return confirm('¿Estás seguro de que quieres eliminar este usuario?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted">
                                        <i class="fas fa-info-circle me-2"></i>No hay usuarios registrados
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Modal para agregar/editar usuario -->
<div class="modal fade" id="usuarioModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Nuevo Usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="usuarioForm" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit-id">
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Usuario *</label>
                            <input type="text" name="usuario" id="edit-usuario" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Contraseña *</label>
                            <input type="password" name="password" id="edit-password" class="form-control" required>
                            <small class="text-muted">Mínimo 6 caracteres</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nombre Completo *</label>
                            <input type="text" name="nombre_completo" id="edit-nombre_completo" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" id="edit-email" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Rol *</label>
                            <select name="rol" id="edit-rol" class="form-select" required>
                                <option value="">Seleccionar...</option>
                                <option value="admin">Administrador</option>
                                <option value="supervisor">Supervisor</option>
                                <option value="usuario">Usuario</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" name="activo" id="edit-activo" checked>
                                <label class="form-check-label" for="edit-activo">
                                    Usuario Activo
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" name="agregar" id="btn-agregar" class="btn btn-success">Agregar Usuario</button>
                    <button type="submit" name="editar" id="btn-editar" class="btn btn-primary d-none">Actualizar Usuario</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para cambiar contraseña -->
<div class="modal fade" id="passwordModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cambiar Contraseña</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" id="password-id">
                    
                    <div class="mb-3">
                        <label class="form-label">Nueva Contraseña *</label>
                        <input type="password" name="nueva_password" class="form-control" required minlength="6">
                        <small class="text-muted">Mínimo 6 caracteres</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" name="cambiar_password" class="btn btn-warning">Cambiar Contraseña</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editarUsuario(usuario) {
    document.getElementById('modalTitle').textContent = 'Editar Usuario';
    document.getElementById('edit-id').value = usuario.id;
    document.getElementById('edit-usuario').value = usuario.usuario;
    document.getElementById('edit-password').value = ''; // No mostrar contraseña
    document.getElementById('edit-password').required = false; // No requerir en edición
    document.getElementById('edit-nombre_completo').value = usuario.nombre_completo;
    document.getElementById('edit-email').value = usuario.email;
    document.getElementById('edit-rol').value = usuario.rol;
    document.getElementById('edit-activo').checked = usuario.activo == 1;
    
    document.getElementById('btn-agregar').classList.add('d-none');
    document.getElementById('btn-editar').classList.remove('d-none');
    
    new bootstrap.Modal(document.getElementById('usuarioModal')).show();
}

function cambiarPassword(usuarioId) {
    document.getElementById('password-id').value = usuarioId;
    new bootstrap.Modal(document.getElementById('passwordModal')).show();
}

// Resetear modal al cerrar
document.getElementById('usuarioModal').addEventListener('hidden.bs.modal', function () {
    document.getElementById('usuarioForm').reset();
    document.getElementById('modalTitle').textContent = 'Nuevo Usuario';
    document.getElementById('btn-agregar').classList.remove('d-none');
    document.getElementById('btn-editar').classList.add('d-none');
    document.getElementById('edit-password').required = true;
});
</script>

<?php include 'includes/footer.php'; ?>
