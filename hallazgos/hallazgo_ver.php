<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

include("../conex.php");
?>
<link rel="stylesheet" href="css/hallazgos.css">

<?php

$id = intval($_GET['id']);
$query = "SELECT h.*, r.nombre AS nombre_responsable 
          FROM hallazgos h 
          LEFT JOIN responsables r ON h.id_responsable = r.id 
          WHERE h.id = $id";
$result = mysqli_query($conn, $query);

if ($row = mysqli_fetch_assoc($result)) {
    echo '<div class="hallazgo-detalle">'; 

    // Botón volver
    echo '<a href="javascript:void(0)" class="btn-outline" onclick="cargarPagina(\'hallazgos/hallazgos.php\')">← Volver</a>';

    // Contenedor principal del módulo
    echo "<div class='hallazgo-module'>";

    // Header del módulo
    echo "<h2 class='hallazgo-header'>Detalle Hallazgo #{$row['id']}</h2>";

    // Contenedor horizontal: info + formulario
    echo "<div class='hallazgo-horizontal'>";

        // IZQUIERDA: información
        echo "<div class='hallazgo-info'>";
        echo "<p><strong>Usuario Registra:</strong> {$row['usuario_registra']}</p>";
        echo "<p><strong>Descripción:</strong> {$row['descripcion']}</p>";
        echo "<p><strong>Gravedad:</strong> {$row['gravedad']}</p>";
        echo "<p><strong>Responsable:</strong> {$row['nombre_responsable']}</p>";
        echo "<p><strong>Fecha:</strong> {$row['fecha']}</p>";
        echo "<p><strong>Estado:</strong> {$row['estado']}</p>";
        echo "<p><strong>Acción Correctiva:</strong> {$row['accion_correctiva']}</p>";
        echo "</div>"; // fin hallazgo-info

        // DERECHA: formulario
        echo "<div class='hallazgo-editar'>";
        echo "<h3>Actualizar Hallazgo</h3>";
        echo "<form id='formActualizarHallazgo' enctype='multipart/form-data' novalidate>";
        echo "<input type='hidden' name='id' value='{$row['id']}'>";

        echo "<label><strong>Respuesta / Seguimiento:</strong></label>";
        echo "<textarea name='respuesta' rows='3'></textarea>";

        echo "<label><strong>Estado:</strong></label>";
        echo "<select name='estado'>
                <option value='Pendiente' " . ($row['estado']=='Pendiente'?'selected':'') . ">Pendiente</option>
                <option value='En proceso' " . ($row['estado']=='En proceso'?'selected':'') . ">En proceso</option>
                <option value='Cerrado' " . ($row['estado']=='Cerrado'?'selected':'') . ">Cerrado</option>
                <option value='Abierto' " . ($row['estado']=='Abierto'?'selected':'') . ">Abierto</option>
              </select>";

        echo "<label><strong>Responsable:</strong></label>";
        $responsables = mysqli_query($conn, "SELECT id, nombre FROM responsables");
        echo "<select name='id_responsable'>";
        while ($r = mysqli_fetch_assoc($responsables)) {
            $sel = ($row['id_responsable'] == $r['id']) ? 'selected' : '';
            echo "<option value='{$r['id']}' $sel>{$r['nombre']}</option>";
        }
        echo "</select>";

        echo "<div id='mensajesActualizar'></div>";
        echo "<button type='submit' class='btn-guardar'>Guardar Cambios</button>";
        echo "</form>";
        echo "</div>"; // fin hallazgo-editar

    echo "</div>"; // fin hallazgo-horizontal

    // HISTORIAL debajo
    $historial = mysqli_query($conn, "SELECT * FROM seguimiento_hallazgos WHERE id_hallazgo=$id ORDER BY fecha DESC");
    if (mysqli_num_rows($historial) > 0) {
        echo "<div class='hallazgo-historial'>";
        echo "<h3> Historial de Respuestas</h3>";
        while ($h = mysqli_fetch_assoc($historial)) {
            echo "<p><strong>{$h['usuario']}</strong> ({$h['fecha']}):<br> {$h['respuesta']}</p><hr>";
        }
        echo "</div>";
    }

    echo "</div>"; // fin hallazgo-module
    echo "</div>"; // fin hallazgo-detalle
} else {
    echo "<p>Hallazgo no encontrado.</p>";
}
?>
