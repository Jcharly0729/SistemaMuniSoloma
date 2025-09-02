<?php
session_start();
if (!isset($_SESSION['usuario'])) { 
    header("Location: index.php"); 
    exit(); 
}
include 'conexion.php';

// Obtener estadísticas
$stats = [];

// Total de proyectos por estado
$proyectos_estado = $conn->query("SELECT estado, COUNT(*) as total FROM proyectos GROUP BY estado");
$stats['proyectos_estado'] = [];
while ($row = $proyectos_estado->fetch_assoc()) {
    $stats['proyectos_estado'][] = $row;
}

// Total de empleados por departamento
$empleados_depto = $conn->query("SELECT departamento, COUNT(*) as total FROM empleados GROUP BY departamento");
$stats['empleados_depto'] = [];
while ($row = $empleados_depto->fetch_assoc()) {
    $stats['empleados_depto'][] = $row;
}

// Proyectos por comunidad
$proyectos_comunidad = $conn->query("SELECT comunidad, COUNT(*) as total FROM proyectos GROUP BY comunidad ORDER BY total DESC LIMIT 10");
$stats['proyectos_comunidad'] = [];
while ($row = $proyectos_comunidad->fetch_assoc()) {
    $stats['proyectos_comunidad'][] = $row;
}

// Costos totales por categoría
$costos_categoria = $conn->query("SELECT categoria, SUM(costo_total) as total FROM proyectos GROUP BY categoria ORDER BY total DESC");
$stats['costos_categoria'] = [];
while ($row = $costos_categoria->fetch_assoc()) {
    $stats['costos_categoria'][] = $row;
}

// Proyectos recientes
$proyectos_recientes = $conn->query("SELECT * FROM proyectos ORDER BY id DESC LIMIT 5");
$stats['proyectos_recientes'] = [];
while ($row = $proyectos_recientes->fetch_assoc()) {
    $stats['proyectos_recientes'][] = $row;
}

// Empleados recientes
$empleados_recientes = $conn->query("SELECT * FROM empleados ORDER BY id DESC LIMIT 5");
$stats['empleados_recientes'] = [];
while ($row = $empleados_recientes->fetch_assoc()) {
    $stats['empleados_recientes'][] = $row;
}
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<main>
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-chart-bar me-2"></i>Reportes y Estadísticas</h2>
            <div>
                <button class="btn btn-success me-2" onclick="exportarPDF()">
                    <i class="fas fa-file-pdf me-2"></i>Exportar PDF
                </button>
  <button class="btn btn-success me-2" onclick="window.location.href='exportar_pdf.php'">
    <i class="fas fa-file-pdf me-2"></i>Exportar PDF
</button>

            </div>
        </div>

        <!-- Tarjetas de resumen -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Total Proyectos</h6>
                                <h3 class="mb-0"><?= array_sum(array_column($stats['proyectos_estado'], 'total')); ?></h3>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-project-diagram fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Total Empleados</h6>
                                <h3 class="mb-0"><?= array_sum(array_column($stats['empleados_depto'], 'total')); ?></h3>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-users fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-dark">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Proyectos en Progreso</h6>
                                <h3 class="mb-0">
                                    <?php 
                                    $en_progreso = 0;
                                    foreach ($stats['proyectos_estado'] as $estado) {
                                        if ($estado['estado'] == 'en_progreso') {
                                            $en_progreso = $estado['total'];
                                            break;
                                        }
                                    }
                                    echo $en_progreso;
                                    ?>
                                </h3>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-clock fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Costo Total</h6>
                                <h3 class="mb-0">Q<?= number_format(array_sum(array_column($stats['costos_categoria'], 'total')), 2); ?></h3>
                            </div>
                            <div class="align-self-center">
                                <span style="font-size:1.5rem; font-weight:bold;"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Gráfico de proyectos por estado -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-chart-pie me-2"></i>Proyectos por Estado
                        </h5>
                    </div>
                    <div class="card-body">
                        <canvas id="estadoChart" width="400" height="200"></canvas>
                    </div>
                </div>
            </div>

            <!-- Gráfico de empleados por departamento -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-chart-bar me-2"></i>Empleados por Departamento
                        </h5>
                    </div>
                    <div class="card-body">
                        <canvas id="deptoChart" width="400" height="200"></canvas>
                    </div>
                </div>
            </div>

            <!-- Proyectos por comunidad -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-map-marker-alt me-2"></i>Proyectos por Comunidad
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Comunidad</th>
                                        <th>Total Proyectos</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($stats['proyectos_comunidad'] as $comunidad): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($comunidad['comunidad']); ?></td>
                                            <td><span class="badge bg-primary"><?= $comunidad['total']; ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Costos por categoría -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-money-bill-wave me-2"></i>Costos por Categoría
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Categoría</th>
                                        <th>Total (Q)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($stats['costos_categoria'] as $categoria): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($categoria['categoria']); ?></td>
                                            <td><span class="badge bg-success">Q<?= number_format($categoria['total'], 2); ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Proyectos recientes -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-history me-2"></i>Proyectos Recientes
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush">
                            <?php foreach ($stats['proyectos_recientes'] as $proyecto): ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1"><?= htmlspecialchars($proyecto['nombre']); ?></h6>
                                        <small class="text-muted"><?= htmlspecialchars($proyecto['comunidad']); ?></small>
                                    </div>
                                    <span class="badge bg-<?= $proyecto['estado'] == 'nuevo' ? 'primary' : ($proyecto['estado'] == 'en_progreso' ? 'warning' : 'success'); ?>">
                                        <?= ucfirst(str_replace('_', ' ', $proyecto['estado'])); ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empleados recientes -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-user-plus me-2"></i>Empleados Recientes
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush">
                            <?php foreach ($stats['empleados_recientes'] as $empleado): ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1"><?= htmlspecialchars($empleado['nombre'] . ' ' . $empleado['apellido']); ?></h6>
                                        <small class="text-muted"><?= htmlspecialchars($empleado['cargo']); ?></small>
                                    </div>
                                    <span class="badge bg-info"><?= htmlspecialchars($empleado['departamento']); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Chart.js para gráficos -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Gráfico de proyectos por estado
const estadoCtx = document.getElementById('estadoChart').getContext('2d');
new Chart(estadoCtx, {
    type: 'doughnut',
    data: {
        labels: <?= json_encode(array_column($stats['proyectos_estado'], 'estado')); ?>,
        datasets: [{
            data: <?= json_encode(array_column($stats['proyectos_estado'], 'total')); ?>,
            backgroundColor: [
                '#007bff',
                '#ffc107',
                '#28a745',
                '#6c757d'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Gráfico de empleados por departamento
const deptoCtx = document.getElementById('deptoChart').getContext('2d');
new Chart(deptoCtx, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($stats['empleados_depto'], 'departamento')); ?>,
        datasets: [{
            label: 'Empleados',
            data: <?= json_encode(array_column($stats['empleados_depto'], 'total')); ?>,
            backgroundColor: '#17a2b8',
            borderColor: '#138496',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});

// Funciones de exportación
function exportarPDF() {
    alert('Función de exportación PDF en desarrollo');
}

function exportarExcel() {
    alert('Función de exportación Excel en desarrollo');
}
</script>

<?php include 'includes/footer.php'; ?>
