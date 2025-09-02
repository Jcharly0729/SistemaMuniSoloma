<?php
session_start();
if (!isset($_SESSION['usuario'])) { 
    header("Location: index.php"); 
    exit(); 
}
include 'conexion.php';

// Insertar trabajo nuevo
if (isset($_POST['agregar'])) {
    $titulo = trim($_POST['titulo']);
    $descripcion = trim($_POST['descripcion']);
    $proyecto_id = $_POST['proyecto_id'];
    $empleado_id = $_POST['empleado_id'];
    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin = $_POST['fecha_fin'];
    $prioridad = $_POST['prioridad'];
    $estado = $_POST['estado'];
    $notas = trim($_POST['notas']);

    $sql = "INSERT INTO trabajos (titulo, descripcion, proyecto_id, empleado_id, fecha_inicio, fecha_fin, prioridad, estado, notas, fecha_creacion) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssiisssss", $titulo, $descripcion, $proyecto_id, $empleado_id, $fecha_inicio, $fecha_fin, $prioridad, $estado, $notas);
    
    if ($stmt->execute()) {
        $mensaje = "✅ Trabajo agregado exitosamente";
    } else {
        $error = "❌ Error al agregar trabajo: " . $conn->error;
    }
}

// Actualizar trabajo
if (isset($_POST['editar'])) {
    $id = $_POST['id'];
    $titulo = trim($_POST['titulo']);
    $descripcion = trim($_POST['descripcion']);
    $proyecto_id = $_POST['proyecto_id'];
    $empleado_id = $_POST['empleado_id'];
    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin = $_POST['fecha_fin'];
    $prioridad = $_POST['prioridad'];
    $estado = $_POST['estado'];
    $notas = trim($_POST['notas']);

    $sql = "UPDATE trabajos SET titulo=?, descripcion=?, proyecto_id=?, empleado_id=?, fecha_inicio=?, fecha_fin=?, prioridad=?, estado=?, notas=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssiisssssi", $titulo, $descripcion, $proyecto_id, $empleado_id, $fecha_inicio, $fecha_fin, $prioridad, $estado, $notas, $id);
    
    if ($stmt->execute()) {
        $mensaje = "✅ Trabajo actualizado exitosamente";
    } else {
        $error = "❌ Error al actualizar trabajo: " . $conn->error;
    }
}

// Eliminar trabajo
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $sql = "DELETE FROM trabajos WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $mensaje = "✅ Trabajo eliminado exitosamente";
    } else {
        $error = "❌ Error al eliminar trabajo: " . $conn->error;
    }
}

// Obtener trabajos con información relacionada
$sql = "SELECT t.*, p.nombre as proyecto_nombre, e.nombre as empleado_nombre, e.apellido as empleado_apellido 
        FROM trabajos t 
        LEFT JOIN proyectos p ON t.proyecto_id = p.id 
        LEFT JOIN empleados e ON t.empleado_id = e.id 
        ORDER BY t.fecha_creacion DESC";
$result = $conn->query($sql);

// Obtener proyectos para el formulario
$proyectos = $conn->query("SELECT id, nombre FROM proyectos ORDER BY nombre");

// Obtener empleados para el formulario
$empleados = $conn->query("SELECT id, nombre, apellido FROM empleados ORDER BY apellido, nombre");
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<main>
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-tools me-2"></i>Gestión de Trabajos</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#trabajoModal">
                <i class="fas fa-plus me-2"></i>Nuevo Trabajo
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

        <!-- Filtros -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Filtrar por Estado</label>
                        <select class="form-select" id="filtroEstado">
                            <option value="">Todos los estados</option>
                            <option value="pendiente">Pendiente</option>
                            <option value="en_progreso">En Progreso</option>
                            <option value="completado">Completado</option>
                            <option value="cancelado">Cancelado</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Filtrar por Prioridad</label>
                        <select class="form-select" id="filtroPrioridad">
                            <option value="">Todas las prioridades</option>
                            <option value="baja">Baja</option>
                            <option value="media">Media</option>
                            <option value="alta">Alta</option>
                            <option value="urgente">Urgente</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Filtrar por Proyecto</label>
                        <select class="form-select" id="filtroProyecto">
                            <option value="">Todos los proyectos</option>
                            <?php while ($proyecto = $proyectos->fetch_assoc()): ?>
                                <option value="<?= $proyecto['id']; ?>"><?= htmlspecialchars($proyecto['nombre']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Filtrar por Empleado</label>
                        <select class="form-select" id="filtroEmpleado">
                            <option value="">Todos los empleados</option>
                            <?php 
                            $empleados->data_seek(0); // Resetear el puntero
                            while ($empleado = $empleados->fetch_assoc()): 
                            ?>
                                <option value="<?= $empleado['id']; ?>"><?= htmlspecialchars($empleado['apellido'] . ', ' . $empleado['nombre']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de trabajos -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="tablaTrabajos">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Título</th>
                                <th>Proyecto</th>
                                <th>Empleado</th>
                                <th>Fechas</th>
                                <th>Prioridad</th>
                                <th>Estado</th>
                                <th>Progreso</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result && $result->num_rows > 0): ?>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr data-estado="<?= $row['estado']; ?>" 
                                        data-prioridad="<?= $row['prioridad']; ?>" 
                                        data-proyecto="<?= $row['proyecto_id']; ?>" 
                                        data-empleado="<?= $row['empleado_id']; ?>">
                                        <td><?= $row['id']; ?></td>
                                        <td>
                                            <strong><?= htmlspecialchars($row['titulo']); ?></strong>
                                            <br><small class="text-muted"><?= htmlspecialchars(substr($row['descripcion'], 0, 50)) . '...'; ?></small>
                                        </td>
                                        <td>
                                            <?php if ($row['proyecto_nombre']): ?>
                                                <span class="badge bg-info"><?= htmlspecialchars($row['proyecto_nombre']); ?></span>
                                            <?php else: ?>
                                                <span class="text-muted">Sin proyecto</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($row['empleado_nombre']): ?>
                                                <?= htmlspecialchars($row['empleado_apellido'] . ', ' . $row['empleado_nombre']); ?>
                                            <?php else: ?>
                                                <span class="text-muted">Sin asignar</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <small>
                                                <strong>Inicio:</strong> <?= date('d/m/Y', strtotime($row['fecha_inicio'])); ?><br>
                                                <strong>Fin:</strong> <?= date('d/m/Y', strtotime($row['fecha_fin'])); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <?php
                                            $prioridad_colors = [
                                                'baja' => 'success',
                                                'media' => 'info',
                                                'alta' => 'warning',
                                                'urgente' => 'danger'
                                            ];
                                            $prioridad_color = $prioridad_colors[$row['prioridad']] ?? 'secondary';
                                            ?>
                                            <span class="badge bg-<?= $prioridad_color; ?>">
                                                <?= ucfirst($row['prioridad']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php
                                            $estado_colors = [
                                                'pendiente' => 'secondary',
                                                'en_progreso' => 'warning',
                                                'completado' => 'success',
                                                'cancelado' => 'danger'
                                            ];
                                            $estado_color = $estado_colors[$row['estado']] ?? 'secondary';
                                            ?>
                                            <span class="badge bg-<?= $estado_color; ?>">
                                                <?= ucfirst(str_replace('_', ' ', $row['estado'])); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php
                                            $fecha_inicio = new DateTime($row['fecha_inicio']);
                                            $fecha_fin = new DateTime($row['fecha_fin']);
                                            $fecha_actual = new DateTime();
                                            
                                            if ($row['estado'] == 'completado') {
                                                $progreso = 100;
                                            } elseif ($row['estado'] == 'cancelado') {
                                                $progreso = 0;
                                            } else {
                                                $total_dias = $fecha_fin->diff($fecha_inicio)->days;
                                                $dias_transcurridos = $fecha_actual->diff($fecha_inicio)->days;
                                                
                                                if ($total_dias > 0) {
                                                    $progreso = min(100, max(0, ($dias_transcurridos / $total_dias) * 100));
                                                } else {
                                                    $progreso = 0;
                                                }
                                            }
                                            
                                            $color_progreso = 'success';
                                            if ($progreso < 30) $color_progreso = 'danger';
                                            elseif ($progreso < 70) $color_progreso = 'warning';
                                            ?>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-<?= $color_progreso; ?>" 
                                                     style="width: <?= $progreso; ?>%" 
                                                     role="progressbar">
                                                    <?= round($progreso); ?>%
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button class="btn btn-sm btn-primary" onclick="editarTrabajo(<?= htmlspecialchars(json_encode($row)); ?>)">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-info" onclick="verDetalles(<?= htmlspecialchars(json_encode($row)); ?>)">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <a href="?eliminar=<?= $row['id']; ?>" class="btn btn-sm btn-danger" 
                                                   onclick="return confirm('¿Estás seguro de que quieres eliminar este trabajo?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="text-center text-muted">
                                        <i class="fas fa-info-circle me-2"></i>No hay trabajos registrados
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

<!-- Modal para agregar/editar trabajo -->
<div class="modal fade" id="trabajoModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Nuevo Trabajo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="trabajoForm" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit-id">
                    
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Título del Trabajo *</label>
                            <input type="text" name="titulo" id="edit-titulo" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Prioridad *</label>
                            <select name="prioridad" id="edit-prioridad" class="form-select" required>
                                <option value="">Seleccionar...</option>
                                <option value="baja">Baja</option>
                                <option value="media">Media</option>
                                <option value="alta">Alta</option>
                                <option value="urgente">Urgente</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Descripción *</label>
                            <textarea name="descripcion" id="edit-descripcion" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Proyecto</label>
                            <select name="proyecto_id" id="edit-proyecto_id" class="form-select">
                                <option value="">Sin proyecto</option>
                                <?php 
                                $proyectos->data_seek(0); // Resetear el puntero
                                while ($proyecto = $proyectos->fetch_assoc()): 
                                ?>
                                    <option value="<?= $proyecto['id']; ?>"><?= htmlspecialchars($proyecto['nombre']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Empleado Asignado</label>
                            <select name="empleado_id" id="edit-empleado_id" class="form-select">
                                <option value="">Sin asignar</option>
                                <?php 
                                $empleados->data_seek(0); // Resetear el puntero
                                while ($empleado = $empleados->fetch_assoc()): 
                                ?>
                                    <option value="<?= $empleado['id']; ?>"><?= htmlspecialchars($empleado['apellido'] . ', ' . $empleado['nombre']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Fecha de Inicio *</label>
                            <input type="date" name="fecha_inicio" id="edit-fecha_inicio" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Fecha de Fin *</label>
                            <input type="date" name="fecha_fin" id="edit-fecha_fin" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Estado *</label>
                            <select name="estado" id="edit-estado" class="form-select" required>
                                <option value="">Seleccionar...</option>
                                <option value="pendiente">Pendiente</option>
                                <option value="en_progreso">En Progreso</option>
                                <option value="completado">Completado</option>
                                <option value="cancelado">Cancelado</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Notas Adicionales</label>
                            <textarea name="notas" id="edit-notas" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" name="agregar" id="btn-agregar" class="btn btn-success">Agregar Trabajo</button>
                    <button type="submit" name="editar" id="btn-editar" class="btn btn-primary d-none">Actualizar Trabajo</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para ver detalles -->
<div class="modal fade" id="detallesModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalles del Trabajo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detallesContenido">
                <!-- El contenido se llenará dinámicamente -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<script>
// Filtros
document.getElementById('filtroEstado').addEventListener('change', filtrarTrabajos);
document.getElementById('filtroPrioridad').addEventListener('change', filtrarTrabajos);
document.getElementById('filtroProyecto').addEventListener('change', filtrarTrabajos);
document.getElementById('filtroEmpleado').addEventListener('change', filtrarTrabajos);

function filtrarTrabajos() {
    const estado = document.getElementById('filtroEstado').value;
    const prioridad = document.getElementById('filtroPrioridad').value;
    const proyecto = document.getElementById('filtroProyecto').value;
    const empleado = document.getElementById('filtroEmpleado').value;
    
    const filas = document.querySelectorAll('#tablaTrabajos tbody tr');
    
    filas.forEach(fila => {
        let mostrar = true;
        
        if (estado && fila.dataset.estado !== estado) mostrar = false;
        if (prioridad && fila.dataset.prioridad !== prioridad) mostrar = false;
        if (proyecto && fila.dataset.proyecto !== proyecto) mostrar = false;
        if (empleado && fila.dataset.empleado !== empleado) mostrar = false;
        
        fila.style.display = mostrar ? '' : 'none';
    });
}

function editarTrabajo(trabajo) {
    document.getElementById('modalTitle').textContent = 'Editar Trabajo';
    document.getElementById('edit-id').value = trabajo.id;
    document.getElementById('edit-titulo').value = trabajo.titulo;
    document.getElementById('edit-descripcion').value = trabajo.descripcion;
    document.getElementById('edit-proyecto_id').value = trabajo.proyecto_id || '';
    document.getElementById('edit-empleado_id').value = trabajo.empleado_id || '';
    document.getElementById('edit-fecha_inicio').value = trabajo.fecha_inicio;
    document.getElementById('edit-fecha_fin').value = trabajo.fecha_fin;
    document.getElementById('edit-prioridad').value = trabajo.prioridad;
    document.getElementById('edit-estado').value = trabajo.estado;
    document.getElementById('edit-notas').value = trabajo.notas || '';
    
    document.getElementById('btn-agregar').classList.add('d-none');
    document.getElementById('btn-editar').classList.remove('d-none');
    
    new bootstrap.Modal(document.getElementById('trabajoModal')).show();
}

function verDetalles(trabajo) {
    const contenido = `
        <div class="row">
            <div class="col-md-6">
                <h6>Título</h6>
                <p>${trabajo.titulo}</p>
                
                <h6>Descripción</h6>
                <p>${trabajo.descripcion}</p>
                
                <h6>Proyecto</h6>
                <p>${trabajo.proyecto_nombre || 'Sin proyecto'}</p>
                
                <h6>Empleado Asignado</h6>
                <p>${trabajo.empleado_nombre ? trabajo.empleado_apellido + ', ' + trabajo.empleado_nombre : 'Sin asignar'}</p>
            </div>
            <div class="col-md-6">
                <h6>Fechas</h6>
                <p><strong>Inicio:</strong> ${new Date(trabajo.fecha_inicio).toLocaleDateString('es-ES')}</p>
                <p><strong>Fin:</strong> ${new Date(trabajo.fecha_fin).toLocaleDateString('es-ES')}</p>
                
                <h6>Prioridad</h6>
                <p><span class="badge bg-${getPrioridadColor(trabajo.prioridad)}">${trabajo.prioridad.charAt(0).toUpperCase() + trabajo.prioridad.slice(1)}</span></p>
                
                <h6>Estado</h6>
                <p><span class="badge bg-${getEstadoColor(trabajo.estado)}">${trabajo.estado.replace('_', ' ').charAt(0).toUpperCase() + trabajo.estado.replace('_', ' ').slice(1)}</span></p>
                
                <h6>Notas</h6>
                <p>${trabajo.notas || 'Sin notas adicionales'}</p>
            </div>
        </div>
    `;
    
    document.getElementById('detallesContenido').innerHTML = contenido;
    new bootstrap.Modal(document.getElementById('detallesModal')).show();
}

function getPrioridadColor(prioridad) {
    const colores = {
        'baja': 'success',
        'media': 'info',
        'alta': 'warning',
        'urgente': 'danger'
    };
    return colores[prioridad] || 'secondary';
}

function getEstadoColor(estado) {
    const colores = {
        'pendiente': 'secondary',
        'en_progreso': 'warning',
        'completado': 'success',
        'cancelado': 'danger'
    };
    return colores[estado] || 'secondary';
}

// Resetear modal al cerrar
document.getElementById('trabajoModal').addEventListener('hidden.bs.modal', function () {
    document.getElementById('trabajoForm').reset();
    document.getElementById('modalTitle').textContent = 'Nuevo Trabajo';
    document.getElementById('btn-agregar').classList.remove('d-none');
    document.getElementById('btn-editar').classList.add('d-none');
});
</script>

<?php include 'includes/footer.php'; ?>
