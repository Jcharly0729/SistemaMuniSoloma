<?php
session_start();
if (!isset($_SESSION['usuario'])) { 
    header("Location: index.php"); 
    exit(); 
}
include 'conexion.php';

// Insertar empleado nuevo
if (isset($_POST['agregar'])) {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $cargo = $_POST['cargo'];
    $departamento = $_POST['departamento'];
    $salario = $_POST['salario'];
    $fecha_contratacion = $_POST['fecha_contratacion'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];

    $sql = "INSERT INTO empleados (nombre, apellido, cargo, departamento, salario, fecha_contratacion, telefono, email) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssdsss", $nombre, $apellido, $cargo, $departamento, $salario, $fecha_contratacion, $telefono, $email);
    
    if ($stmt->execute()) {
        $mensaje = "✅ Empleado agregado exitosamente";
    } else {
        $error = "❌ Error al agregar empleado: " . $conn->error;
    }
}

// Actualizar empleado
if (isset($_POST['editar'])) {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $cargo = $_POST['cargo'];
    $departamento = $_POST['departamento'];
    $salario = $_POST['salario'];
    $fecha_contratacion = $_POST['fecha_contratacion'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];

    $sql = "UPDATE empleados SET nombre=?, apellido=?, cargo=?, departamento=?, salario=?, fecha_contratacion=?, telefono=?, email=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssdsssi", $nombre, $apellido, $cargo, $departamento, $salario, $fecha_contratacion, $telefono, $email, $id);
    
    if ($stmt->execute()) {
        $mensaje = "✅ Empleado actualizado exitosamente";
    } else {
        $error = "❌ Error al actualizar empleado: " . $conn->error;
    }
}

// Eliminar empleado
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $sql = "DELETE FROM empleados WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $mensaje = "✅ Empleado eliminado exitosamente";
    } else {
        $error = "❌ Error al eliminar empleado: " . $conn->error;
    }
}

// Obtener empleados
$result = $conn->query("SELECT * FROM empleados ORDER BY apellido, nombre");
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<main>
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-users me-2"></i>Gestión de Empleados</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#empleadoModal">
                <i class="fas fa-plus me-2"></i>Nuevo Empleado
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

        <!-- Tabla de empleados -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Apellido</th>
                                <th>Cargo</th>
                                <th>Departamento</th>
                                <th>Salario</th>
                                <th>Fecha Contratación</th>
                                <th>Teléfono</th>
                                <th>Email</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result && $result->num_rows > 0): ?>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $row['id']; ?></td>
                                        <td><?= htmlspecialchars($row['nombre']); ?></td>
                                        <td><?= htmlspecialchars($row['apellido']); ?></td>
                                        <td>
                                            <span class="badge bg-info"><?= htmlspecialchars($row['cargo']); ?></span>
                                        </td>
                                        <td><?= htmlspecialchars($row['departamento']); ?></td>
                                        <td>Q<?= number_format($row['salario'], 2); ?></td>
                                        <td><?= date('d/m/Y', strtotime($row['fecha_contratacion'])); ?></td>
                                        <td><?= htmlspecialchars($row['telefono']); ?></td>
                                        <td><?= htmlspecialchars($row['email']); ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-primary" onclick="editarEmpleado(<?= htmlspecialchars(json_encode($row)); ?>)">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <a href="?eliminar=<?= $row['id']; ?>" class="btn btn-sm btn-danger" 
                                               onclick="return confirm('¿Estás seguro de que quieres eliminar este empleado?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="10" class="text-center text-muted">
                                        <i class="fas fa-info-circle me-2"></i>No hay empleados registrados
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

<!-- Modal para agregar/editar empleado -->
<div class="modal fade" id="empleadoModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Nuevo Empleado</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="empleadoForm" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit-id">
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nombre *</label>
                            <input type="text" name="nombre" id="edit-nombre" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Apellido *</label>
                            <input type="text" name="apellido" id="edit-apellido" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Cargo *</label>
                            <input type="text" name="cargo" id="edit-cargo" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Departamento *</label>
                            <select name="departamento" id="edit-departamento" class="form-select" required>
                                <option value="">Seleccionar...</option>
                                <option value="Administración">Administración</option>
                                <option value="Obras Públicas">Obras Públicas</option>
                                <option value="Servicios Municipales">Servicios Municipales</option>
                                <option value="Desarrollo Social">Desarrollo Social</option>
                                <option value="Seguridad">Seguridad</option>
                                <option value="Medio Ambiente">Medio Ambiente</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Salario (Q) *</label>
                            <input type="number" name="salario" id="edit-salario" class="form-control" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Fecha de Contratación *</label>
                            <input type="date" name="fecha_contratacion" id="edit-fecha_contratacion" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Teléfono</label>
                            <input type="tel" name="telefono" id="edit-telefono" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" id="edit-email" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" name="agregar" id="btn-agregar" class="btn btn-success">Agregar Empleado</button>
                    <button type="submit" name="editar" id="btn-editar" class="btn btn-primary d-none">Actualizar Empleado</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editarEmpleado(empleado) {
    document.getElementById('modalTitle').textContent = 'Editar Empleado';
    document.getElementById('edit-id').value = empleado.id;
    document.getElementById('edit-nombre').value = empleado.nombre;
    document.getElementById('edit-apellido').value = empleado.apellido;
    document.getElementById('edit-cargo').value = empleado.cargo;
    document.getElementById('edit-departamento').value = empleado.departamento;
    document.getElementById('edit-salario').value = empleado.salario;
    document.getElementById('edit-fecha_contratacion').value = empleado.fecha_contratacion;
    document.getElementById('edit-telefono').value = empleado.telefono;
    document.getElementById('edit-email').value = empleado.email;
    
    document.getElementById('btn-agregar').classList.add('d-none');
    document.getElementById('btn-editar').classList.remove('d-none');
    
    new bootstrap.Modal(document.getElementById('empleadoModal')).show();
}

// Resetear modal al cerrar
document.getElementById('empleadoModal').addEventListener('hidden.bs.modal', function () {
    document.getElementById('empleadoForm').reset();
    document.getElementById('modalTitle').textContent = 'Nuevo Empleado';
    document.getElementById('btn-agregar').classList.remove('d-none');
    document.getElementById('btn-editar').classList.add('d-none');
});
</script>

<?php include 'includes/footer.php'; ?>
