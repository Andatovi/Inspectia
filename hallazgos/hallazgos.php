<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

include("../conex.php");
?>
<link rel="stylesheet" href="/Yonvilla/web/IngWeb/css/hallazgos.css">

<a href="javascript:void(0)" class="btn-outline" onclick="cargarPagina('dashboard.php')">← Volver</a>

<div class="hallazgo-module">
    <div class="hallazgo-header">
        <h2>Gestión de Hallazgos</h2>
    </div>
    <p>Registra los hallazgos detectados en las inspecciones y haz seguimiento a sus acciones correctivas.</p>
    <a href="javascript:void(0)" onclick="cargarPagina('hallazgos/hallazgo_nuevo.php');" class="hallazgo-submit">
      Nuevo Hallazgo
    </a>
</div>

<div class="hallazgo-module">
    <h2>Listado de Hallazgos</h2>

    <!-- Contenedor con scroll -->
    <div class="hallazgo-table-wrapper">
        <table class="hallazgo-table">
            <colgroup>
                <col style="width: 4%">
                <col style="width: 20%">
                <col style="width: 10%">
                <col style="width: 15%">
                <col style="width: 11%">
                <col style="width: 10%">
                <col style="width: 25%">
            </colgroup>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Descripción</th>
                    <th>Gravedad</th>
                    <th>Responsable</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th class="acciones">Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $query = "SELECT h.*, r.nombre AS nombre_responsable 
            FROM hallazgos h 
            LEFT JOIN responsables r ON h.id_responsable = r.id 
            ORDER BY h.id ASC";

            $result = mysqli_query($conn, $query);

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $estadoClass = '';
                    if ($row['estado'] == 'Pendiente') $estadoClass = 'estado-pendiente';
                    if ($row['estado'] == 'En Proceso') $estadoClass = 'estado-proceso';
                    if ($row['estado'] == 'Cerrado') $estadoClass = 'estado-cerrado';
                ?>
                   <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['descripcion']; ?></td>
                        <td><?php echo $row['gravedad']; ?></td>
                        <td><?php echo $row['nombre_responsable']; ?></td>
                        <td><?php echo $row['fecha']; ?></td>
                        <td class="<?php echo $estadoClass; ?>"><?php echo $row['estado']; ?></td>
                        <td class="acciones">
                            <a href="javascript:void(0)" onclick="cargarPagina('hallazgos/hallazgo_ver.php?id=<?php echo $row['id']; ?>')" class="ver">Soporte</a>
                            <?php if ($row['evidencia']) { 
                                $evidenciaPath = './evidencias/' . htmlspecialchars($row['evidencia']); ?>
                                <button class="btn-evidencia" data-evidencia="<?php echo $evidenciaPath; ?>">Ver Evidencia</button>
                            <?php } ?>
                        </td>
                    </tr>
                    <?php
                }
            } else {
                echo "<tr><td colspan='7'>No hay hallazgos registrados</td></tr>";
            }

?>
</tbody>
</table>
</div>
</div>
<!-- Modal para ver evidencias -->
<div id="modalEvidencia" class="modal-evidencia" onclick="cerrarModal(event)">
  <span class="cerrar-modal">&times;</span>
  <img class="modal-contenido" id="modalImg">
</div>

 <!--<a href='javascript:void(0)' onclick='eliminarHallazgo({$row['id']})' class='eliminar'>Eliminar</a> para eliminar-->