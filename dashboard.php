<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit(); }
include 'conexion.php';

function countOrZero($conn, $table) {
    $ex = $conn->query("SHOW TABLES LIKE '$table'");
    if ($ex && $ex->num_rows > 0) {
        $r = $conn->query("SELECT COUNT(*) c FROM $table");
        if ($r) { $row = $r->fetch_assoc(); return (int)$row['c']; }
    }
    return 0;
}
$totalProy = countOrZero($conn, 'proyectos');
$totalEmpl = countOrZero($conn, 'empleados');
$totalRep  = countOrZero($conn, 'reportes');
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<main>
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>📊 Panel de Control</h2>
    <div class="text-muted">👋 Bienvenido <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong></div>
  </div>

  <div class="row g-4">
    <!-- Proyectos -->
    <div class="col-md-4">
      <div class="card text-white shadow" style="background: linear-gradient(135deg, #007bff 0%, #3399ff 100%);">
        <div class="card-body">
          <h5 class="card-title"><i class="fas fa-project-diagram me-2"></i>Proyectos</h5>
          <p class="fs-2 m-0"><?php echo $totalProy; ?></p>
          <a href="proyectos.php" class="btn btn-light btn-sm mt-2">Ver más</a>
        </div>
      </div>
    </div>

    <!-- Empleados -->
    <div class="col-md-4">
      <div class="card text-white shadow" style="background: linear-gradient(135deg, #0066cc 0%, #3399ff 100%);">
        <div class="card-body">
          <h5 class="card-title"><i class="fas fa-users me-2"></i>Empleados</h5>
          <p class="fs-2 m-0"><?php echo $totalEmpl; ?></p>
          <a href="empleados.php" class="btn btn-light btn-sm mt-2">Ver más</a>
        </div>
      </div>
    </div>

    <!-- Reportes -->
    <div class="col-md-4">
      <div class="card text-white shadow" style="background: linear-gradient(135deg, #005bb5 0%, #3399ff 100%);">
        <div class="card-body">
          <h5 class="card-title"><i class="fas fa-chart-bar me-2"></i>Reportes</h5>
          <p class="fs-2 m-0"><?php echo $totalRep; ?></p>
          <a href="reportes.php" class="btn btn-light btn-sm mt-2">Ver más</a>
        </div>
      </div>
    </div>
  </div>
</main>

<?php include 'includes/footer.php'; ?>
