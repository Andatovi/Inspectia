<?php
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['usuario'])) {
    echo '<div class="no-autorizado"><p>No autorizado. <a href="index.php">Volver al inicio</a></p></div>';
    exit();
}
?>
<style>
    /* Fuente más moderna */
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap');

body {
  font-family: 'Inter', sans-serif;
}

/* Dashboard */
.dashboard .bienvenida {
  text-align: center;
  font-size: 2.2rem;
  margin-bottom: 0.5rem;
  color: #2d4f2d;
}

.dashboard .bienvenida-sub {
  text-align: center;
  color: #666;
  margin-bottom: 2rem;
}

/* Íconos grandes */
.modulo .icono {
  font-size: 2.5rem;
  margin-bottom: 12px;
}

/* Colores por módulo */
/*.modulo.produccion {
  border-left: 5px solid #4caf50;
}
.modulo.auditorias {
  border-left: 5px solid #2196f3;
}
.modulo.reportes {
  border-left: 5px solid #ff9800;
}*/
.modulo.hallazgos {
  border-left: 5px solid #4caf50;
}

.modulo-link:hover {
  transform: translateY(-5px);
  background: #f1fdf6;
  border-color: #4caf50;
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
}


.badge {
  font-size: 0.7rem;
  background-color: #ccc;
  color: #333;
  padding: 3px 6px;
  border-radius: 4px;
  margin-left: 8px;
  vertical-align: middle;
}
.no-disponible {
  opacity: 0.6;
  cursor: not-allowed;
}
.no-disponible:hover {
  transform: none;
  box-shadow: none;
}

.modulo .icono img {
  width: 50px; 
  height: 50px;
  object-fit: contain;
  margin-bottom: 12px;
}


</style>


<section class="modulos dashboard">
  <h2 class="bienvenida"> ¡Hola, <?php echo htmlspecialchars($_SESSION['usuario']); ?>!</h2>
  <p class="bienvenida-sub">Selecciona un módulo para comenzar a trabajar.</p>

  <div class="modulos-grid">
    <div class="modulo produccion no-disponible">
        <div class="icono">
            <img src="assets\fabricar.png" alt="Ícono de Producción" />
        </div>
        <h3>Producción <span class="badge">En desarrollo</span></h3>
        <p>Supervisa la línea de producción y detecta desviaciones.</p>
    </div>


    <div class="modulo auditorias no-disponible">
        <div class="icono">
            <img src="assets\auditoria.png" alt="Ícono de auditorias" />
        </div>
      <h3>Auditorías<span class="badge">En desarrollo</span></h3>
      <p>Planifica y gestiona auditorías internas y externas.</p>
    </div>

    <div class="modulo reportes no-disponible">
        <div class="icono">
            <img src="assets\informe.png" alt="Ícono de reportes" />
        </div>
      <h3>Reportes<span class="badge">En desarrollo</span></h3>
      <p>Visualiza estadísticas, gráficas y reportes comparativos.</p>
    </div>

    <div class="modulo hallazgos modulo-link" onclick="cargarPagina('hallazgos/hallazgos.php')">
        <div class="icono">
            <img src="assets\hallazgo.png" alt="Ícono de hallazgos" />
        </div>
      <h3>Gestión de Hallazgos</h3>
      <p>Registra hallazgos, da seguimiento y genera reportes.</p>
    </div>
  </div>
</section>
