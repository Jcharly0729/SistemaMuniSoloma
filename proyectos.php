<?php
session_start();
if (!isset($_SESSION['usuario'])) { 
    header("Location: index.php"); 
    exit(); 
}
include 'conexion.php';

/* ========== CRUD PROYECTOS ========== */

// Insertar proyecto nuevo
if (isset($_POST['agregar'])) {
    $nombre       = $_POST['nombre'];
    $descripcion  = $_POST['descripcion'];
    $estado       = $_POST['estado'];
    $categoria    = $_POST['categoria'];
    $comunidad    = $_POST['comunidad'];
    $avance       = (int)$_POST['avance'];
    $costo_total  = (float)$_POST['costo_total'];

    $sql = "INSERT INTO proyectos (nombre, descripcion, estado, categoria, comunidad, avance, costo_total)
            VALUES ('$nombre', '$descripcion', '$estado', '$categoria', '$comunidad', $avance, $costo_total)";
    $conn->query($sql);
}

// Actualizar proyecto
if (isset($_POST['editar'])) {
    $id           = (int)$_POST['id'];
    $nombre       = $_POST['nombre'];
    $descripcion  = $_POST['descripcion'];
    $estado       = $_POST['estado'];
    $categoria    = $_POST['categoria'];
    $comunidad    = $_POST['comunidad'];
    $avance       = (int)$_POST['avance'];
    $costo_total  = (float)$_POST['costo_total'];

    $sql = "UPDATE proyectos SET 
                nombre='$nombre', 
                descripcion='$descripcion', 
                estado='$estado',
                categoria='$categoria',
                comunidad='$comunidad',
                avance=$avance,
                costo_total=$costo_total
            WHERE id=$id";
    $conn->query($sql);
}

// Eliminar proyecto
if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    $conn->query("DELETE FROM proyectos WHERE id=$id");
}

// Subir archivo
if (isset($_POST['subir_archivo'])) {
    $proyecto_id = (int)$_POST['proyecto_id'];

    if (!empty($_FILES['archivo']['name'])) {
        $directorio = "uploads/";
        if (!is_dir($directorio)) {
            mkdir($directorio, 0777, true);
        }

        $nombreArchivo = basename($_FILES['archivo']['name']);
        $ruta = $directorio . time() . "_" . $nombreArchivo;
        $tipo = $_FILES['archivo']['type'];

        if (move_uploaded_file($_FILES['archivo']['tmp_name'], $ruta)) {
            $conn->query("INSERT INTO archivos_proyecto (proyecto_id, nombre_archivo, ruta_archivo, tipo_archivo) 
                          VALUES ($proyecto_id, '$nombreArchivo', '$ruta', '$tipo')");
        }
    }
}

// Obtener proyectos
$result = $conn->query("SELECT * FROM proyectos ORDER BY id DESC");
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<main>
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-project-diagram me-2"></i>Gestión de Proyectos</h2>
        </div>

        <!-- Formulario -->
<form method="POST" class="mb-4">
    <input type="hidden" name="id" id="edit-id">

    <div class="mb-2">
        <label class="form-label">Nombre del proyecto</label> 
        <input type="text" name="nombre" id="edit-nombre" class="form-control" required>
    </div>

    <div class="mb-2">
        <label class="form-label">Descripción</label>
        <input type="text" name="descripcion" id="edit-descripcion" class="form-control" required>
    </div>

    <div class="mb-2">
        <label class="form-label">Estado</label>
        <select name="estado" id="edit-estado" class="form-select" required>
            <option value="nuevo">NUEVO</option>
            <option value="en_progreso">EN PROGRESO</option>
            <option value="cerrado">FINALIZADO</option>
        </select>
    </div>

    <div class="mb-2">
        <label class="form-label">Categoría</label>
        <input type="text" name="categoria" id="edit-categoria" class="form-control" required>
    </div>

    <div class="mb-2">
        <label class="form-label">Comunidad</label>
        <input type="text" name="comunidad" id="edit-comunidad" class="form-control" required>
    </div>

    <div class="mb-2">
        <label class="form-label">Avance (%)</label>
        <input type="number" name="avance" id="edit-avance" class="form-control" min="0" max="100" value="0" required>
    </div>

    <div class="mb-2">
        <label class="form-label">Costo Total (Q)</label>
        <input type="number" name="costo_total" id="edit-costo" class="form-control" min="0" step="0.01" value="0.00" required>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" name="agregar" id="btn-agregar" class="btn btn-success">➕ Agregar</button>
        <button type="submit" name="editar" id="btn-editar" class="btn btn-primary d-none">✏ Guardar</button>
    </div>
</form>


        <!-- Tabla -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Descripción</th>
                                <th>Estado</th>
                                <th>Categoría</th>
                                <th>Comunidad</th>
                                <th>Avance</th>
                                <th>Costo Total (Q)</th>
                                <th>Archivos</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $row['id']; ?></td>
                                    <td><?= htmlspecialchars($row['nombre']); ?></td>
                                    <td><?= htmlspecialchars($row['descripcion']); ?></td>
                                    <td>
                                        <?php if ($row['estado'] == 'nuevo'): ?>
                                            <span class="badge bg-primary">NUEVO</span>
                                        <?php elseif ($row['estado'] == 'en_progreso'): ?>
                                            <span class="badge bg-warning text-dark">EN PROGRESO</span>
                                        <?php elseif ($row['estado'] == 'cerrado'): ?>
                                            <span class="badge bg-success">FINALIZADO</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary"><?= htmlspecialchars($row['estado']); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($row['categoria']); ?></td>
                                    <td><?= htmlspecialchars($row['comunidad']); ?></td>
                                    <td>
                                        <div class="progress" style="height: 15px;">
                                            <div class="progress-bar 
                                                <?= ($row['avance'] >= 80) ? 'bg-success' : (($row['avance'] >= 50) ? 'bg-warning' : 'bg-danger'); ?>" 
                                                role="progressbar" style="width: <?= (int)$row['avance']; ?>%;">
                                                <?= (int)$row['avance']; ?>%
                                            </div>
                                        </div>
                                    </td>
                                    <td>Q<?= number_format($row['costo_total'], 2); ?></td>
                                    <td>
                                        <form method="POST" enctype="multipart/form-data" class="d-flex" style="gap:5px;">
                                            <input type="hidden" name="proyecto_id" value="<?= $row['id']; ?>">
                                            <input type="file" name="archivo" class="form-control form-control-sm" required>
                                            <button type="submit" name="subir_archivo" class="btn btn-sm btn-secondary">⬆</button>
                                        </form>
                                        <ul class="mt-2">
                                            <?php
                                            $archivos = $conn->query("SELECT * FROM archivos_proyecto WHERE proyecto_id=".$row['id']);
                                            while ($archivo = $archivos->fetch_assoc()): ?>
                                                <li>
                                                    <a href="<?= $archivo['ruta']; ?>" target="_blank"><?= htmlspecialchars($archivo['nombre_archivo']); ?></a>
                                                </li>
                                            <?php endwhile; ?>
                                        </ul>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-primary editar-btn"
                                            data-id="<?= $row['id']; ?>"
                                            data-nombre="<?= htmlspecialchars($row['nombre']); ?>"
                                            data-descripcion="<?= htmlspecialchars($row['descripcion']); ?>"
                                            data-estado="<?= $row['estado']; ?>"
                                            data-categoria="<?= htmlspecialchars($row['categoria']); ?>"
                                            data-comunidad="<?= htmlspecialchars($row['comunidad']); ?>"
                                            data-avance="<?= (int)$row['avance']; ?>"
                                            data-costo_total="<?= (float)$row['costo_total']; ?>">
                                            ✏ Editar
                                        </button>
                                        <a href="proyectos.php?eliminar=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro que deseas eliminar este proyecto?')">🗑 Eliminar</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</main>

<script>
document.querySelectorAll(".editar-btn").forEach(btn => {
    btn.addEventListener("click", function() {
        document.getElementById("edit-id").value = this.dataset.id;
        document.getElementById("edit-nombre").value = this.dataset.nombre;
        document.getElementById("edit-descripcion").value = this.dataset.descripcion;
        document.getElementById("edit-estado").value = this.dataset.estado;
        document.getElementById("edit-categoria").value = this.dataset.categoria;
        document.getElementById("edit-comunidad").value = this.dataset.comunidad;
        document.getElementById("edit-avance").value = this.dataset.avance;
        document.getElementById("edit-costo").value = this.dataset.costo_total;

        document.getElementById("btn-agregar").classList.add("d-none");
        document.getElementById("btn-editar").classList.remove("d-none");
    });
});
</script>

<?php include 'includes/footer.php'; ?>
