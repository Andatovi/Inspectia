
<body>

<!-- Hero -->
  <section class="hero">
    <div class="hero-text">
      <h1>Inspecciones de Calidad para tu Tranquilidad</h1>
      <p class="lead">
        En Inspectia, nos especializamos en ofrecer servicios de inspección precisos. Nuestro enfoque en la gestión de hallazgos garantiza que cada detalle sea documentado y analizado para ti.
      </p>
      <div class="hero-buttons">
        <a href="#servicios" class="btn-filled">Descubre</a>
        <a href="#contacto" class="btn-outline">Contáctanos</a>
      </div>
    </div>
    <div class="hero-image">
      <img src="assets/personas.jpg" alt="Personas trabajando en inspección">
    </div>
  </section>

  <!-- Servicios Clave -->
  <section id="servicios" class="servicios">
    <h2>Servicios Clave</h2>
    <div class="servicios-grid">
      <div class="servicio">
        <h3>Inspección con IA</h3>
        <p>Detectamos fallas en productos y procesos con algoritmos inteligentes entrenados para maximizar la precisión.</p>
      </div>
      <div class="servicio">
        <h3>Gestión de Hallazgos</h3>
        <p>Organiza y da seguimiento a los hallazgos detectados en tus procesos de inspección.</p>
      </div>
      <div class="servicio">
        <h3>Reportes Automáticos</h3>
        <p>Genera informes detallados en tiempo real para la toma de decisiones estratégicas.</p>
      </div>
    </div>
  </section>

<!-- Módulos -->
<section id="modulos" class="modulos">
  <h2>Módulos Disponibles</h2>
  <div class="modulos-grid">
    <div class="modulo">
      <h3>Módulo de Producción</h3>
      <p>Supervisa la línea de producción y detecta desviaciones de calidad.</p>
    </div>
    <div class="modulo">
      <h3>Módulo de Auditorías</h3>
      <p>Planifica y gestiona auditorías internas y externas.</p>
    </div>
    <div class="modulo">
      <h3>Módulo de Reportes</h3>
      <p>Visualiza estadísticas, gráficas y reportes comparativos.</p>
    </div>

    <!-- Gestión de Hallazgos -->
    <?php if (isset($_SESSION['usuario'])): ?>
    <div class="modulo modulo-link" onclick="cargarPagina('hallazgos/hallazgos.php')">
        <h3><strong>Gestión de Hallazgos</strong></h3>
        <p>Accede al módulo de hallazgos para registrar, dar seguimiento y generar reportes.</p>
    </div>
    <?php else: ?>
      <div class="modulo modulo-link" onclick="mostrarAviso()">
        <h3><strong>Gestión de Hallazgos</strong></h3>
        <p>Accede al módulo de hallazgos para registrar, dar seguimiento y generar reportes.</p>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- Caja de aviso -->
<div id="aviso-login" class="aviso"> Debes iniciar sesión para acceder a este módulo.</div>

  <!-- Testimonios -->
  <section class="testimonios">
    <h2>Lo que dicen nuestros clientes</h2>
    <div class="testimonios-grid">
      <div class="testimonio">
        <p>"Inspectia nos ayudó a reducir un 30% los errores de producción en solo 3 meses."</p>
        <span>- Empresa Ficticia S.A.</span>
      </div>
      <div class="testimonio">
        <p>"Gracias al módulo de reportes, ahora tenemos visibilidad total de la calidad en tiempo real."</p>
        <span>- Industrias Demo</span>
      </div>
    </div>
  </section>

  <!-- Contacto -->
  <section id="contacto" class="contacto">
    <h2>Contáctenos</h2>
    <form>
      <input type="text" placeholder="Nombre" required>
      <input type="email" placeholder="Correo electrónico" required>
      <textarea placeholder="Mensaje" required></textarea>
      <button type="submit" class="btn-filled">Enviar</button>
    </form>
  </section>


</body>
</html>