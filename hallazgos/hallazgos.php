<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

include("../conex.php");
?>
<link rel="stylesheet" href="/Yonvilla/web/IngWeb/css/hallazgos.css">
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

                    echo "<tr>
                            <td>{$row['id']}</td>
                            <td>{$row['descripcion']}</td>
                            <td>{$row['gravedad']}</td>
                            <td>{$row['nombre_responsable']}</td>
                            <td>{$row['fecha']}</td>
                            <td class='{$estadoClass}'>{$row['estado']}</td>
                            <td class='acciones'>
                                <a href='javascript:void(0)' onclick='cargarPagina(\"hallazgos/hallazgo_ver.php?id={$row['id']}\")' class='ver'>Ver</a>
                                <a href='javascript:void(0)' onclick='cargarPagina(\"hallazgos/hallazgo_editar.php?id={$row['id']}\")' class='editar'>Editar</a>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='7'>No hay hallazgos registrados</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</div>
 <!--<a href='javascript:void(0)' onclick='eliminarHallazgo({$row['id']})' class='eliminar'>Eliminar</a> para eliminar-->