<?php
session_start();


?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>INSPECTIA-WEB - Sistema de Inspección de Calidad con IA</title>
  <link rel="stylesheet" href="css/estilos.css">

  <!-- Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

</head>
<body>
  <!-- Navbar fijo -->
  <?php include 'navbar.php'; ?>

  <!-- Contenedor dinámico -->
  <div id="contenido">
    <?php 
      if (isset($_SESSION['usuario'])) {
        include 'dashboard.php';  // Mostramos el panel si ya está logueado
      } else {
        include 'inicio.php';     // Mostramos la portada si no ha iniciado sesión
      }
    ?> 
  </div>


  <!-- Footer fijo abajo -->
  <footer class="site-footer">
    <div class="footer-inner">
      <p>© 2025 Inspectia - Todos los derechos reservados</p>
    </div>
  </footer>

      <script src="js/gene.js" defer></script>
</body>
</html>
