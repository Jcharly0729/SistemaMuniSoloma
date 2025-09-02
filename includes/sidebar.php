<div class="sidebar">
  <div class="brand">
    <i class="fas fa-city me-2"></i>
    Sistema Municipal
  </div>
  
  <nav class="sidebar-nav">
    <a href="dashboard.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
      <i class="fas fa-home me-2"></i>🏠 Inicio
    </a>
    <a href="proyectos.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'proyectos.php' ? 'active' : ''; ?>">
      <i class="fas fa-project-diagram me-2"></i>📂 Proyectos
    </a>
    <a href="empleados.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'empleados.php' ? 'active' : ''; ?>">
      <i class="fas fa-users me-2"></i>👷 Empleados
    </a>
    <a href="reportes.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'reportes.php' ? 'active' : ''; ?>">
      <i class="fas fa-chart-bar me-2"></i>📊 Reportes
    </a>
    <a href="trabajos.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'trabajos.php' ? 'active' : ''; ?>">
      <i class="fas fa-tools me-2"></i>🛠 Trabajos
    </a>
    <a href="usuarios.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'usuarios.php' ? 'active' : ''; ?>">
      <i class="fas fa-user-cog me-2"></i>👤 Usuarios
    </a>
    <a href="config.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'config.php' ? 'active' : ''; ?>">
      <i class="fas fa-cog me-2"></i>⚙ Configuración
    </a>
    <a href="perfil.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'perfil.php' ? 'active' : ''; ?>">
      <i class="fas fa-user-edit me-2"></i>🔑 Perfil
    </a>
  </nav>
  
  <div class="sidebar-footer">
    <a href="logout.php" class="nav-link text-danger">
      <i class="fas fa-sign-out-alt me-2"></i>🚪 Cerrar sesión
    </a>
  </div>
</div>
