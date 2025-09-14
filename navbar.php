<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$logueado = isset($_SESSION['usuario']);
?>

<nav class="navbar">
  <div class="nav-inner">
    
    <!-- Logo -->
    <div class="logo">
      <img src="assets/logo.png" alt="Logo Inspectia" class="logo-img">
      <a href="index.php" class="logo-text">INSPECTIA</a>
    </div>

    <!-- Menú derecho -->
    <div class="nav-right">
      <ul class="nav-links">
        <?php if ($logueado): ?>
          <li><a href="index.php#servicios">Servicios</a></li>

          <!-- Dropdown de módulos -->
          <li class="dropdown">
            <a href="#">Módulos ▼</a>
            <ul class="dropdown-menu">
              <li><a href="#">Producción</a></li>
              <li>
                <a href="javascript:void(0)" onclick="cargarPagina('hallazgos/hallazgos.php');" class="activo">Gestión de Hallazgos</a>
              </li>
              <li><a href="#">Auditorías</a></li>
              <li><a href="#">Reportes</a></li>
            </ul>
          </li>

          <li><a href="index.php#contacto">Contacto</a></li>
        <?php endif; ?>
      </ul>

      <div class="actions">
        <?php if ($logueado): ?>
          <span><strong><?php echo strtoupper($_SESSION['usuario']); ?></strong></span>
          <a href="cerrar_sesion.php" class="btn-outline">Cerrar sesión</a>
        <?php else: ?>
          <a href="login.php" class="btn-outline">Login</a>
          <a href="registro.php" class="btn-filled">Registrarme</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
