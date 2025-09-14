<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

include("../conex.php");

$id = intval($_GET['id']);
$query = "SELECT * FROM hallazgos WHERE id = $id";
$result = mysqli_query($conn, $query);

if ($row = mysqli_fetch_assoc($result)) {
    echo '<div class="hallazgo-detalle">'; 

    echo '<link rel="stylesheet" href="/Yonvilla/web/IngWeb/css/hallazgos.css">';
    echo '<a href="javascript:void(0)" class="btn-outline" onclick="cargarPagina(\'hallazgos/hallazgos.php\')">← Volver</a>';

    echo '<div class="hallazgo-module">';
    echo "<h2 class='hallazgo-header'>Detalle Hallazgo #{$row['id']}</h2>";

    echo "<p><strong>Descripción:</strong> {$row['descripcion']}</p>";
    echo "<p><strong>Gravedad:</strong> {$row['gravedad']}</p>";
    echo "<p><strong>Responsable:</strong> {$row['id_responsable']}</p>";
    echo "<p><strong>Fecha:</strong> {$row['fecha']}</p>";
    echo "<p><strong>Estado:</strong> {$row['estado']}</p>";
    echo "<p><strong>Acción Correctiva:</strong> {$row['accion_correctiva']}</p>";

    if ($row['evidencia']) {
        $evidenciaPath = './evidencias/' . htmlspecialchars($row['evidencia']);
        echo '<div class="hallazgo-evidencia">';
        echo "<button class='btn-evidencia' data-evidencia='$evidenciaPath'>Ver Evidencia</button>";
        echo '</div>';
    }

    echo "</div>"; // .hallazgo-module
    echo "</div>"; // .hallazgo-detalle

    // Agrega aquí el modal y el script
    echo <<<HTML

 
    <div id="modalEvidencia" class="modal-evidencia" onclick="cerrarModal(event)">
    <div class="modal-contenido" onclick="event.stopPropagation()">
        <span class="cerrar-modal" onclick="cerrarModal(event)">×</span>
        <img class="modal-img" id="modalImg" src="" alt="Evidencia del hallazgo">
        <p style="font-size: 0.9rem; color: #666;">Haz clic fuera para cerrar</p>
    </div>
    </div>


    HTML;

} else {
    echo "<p>Hallazgo no encontrado.</p>";
}

?>
