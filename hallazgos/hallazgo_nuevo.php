<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

?>

<link rel="stylesheet" href="/Yonvilla/web/IngWeb/css/hallazgos.css">
<a href="javascript:void(0)" class="btn-outline" onclick="cargarPagina('hallazgos/hallazgos.php')">← Volver</a>

<div class="hallazgo-module">
    <div class="hallazgo-header">
        <h2>Nuevo Hallazgo</h2>
    </div>
   <form id="formHallazgo" enctype="multipart/form-data"  class="hallazgo-form" novalidate>
        <div class="hallazgo-fields">
            <div class="hallazgo-group descripcion">
                <label for="descripcion">Descripción <span style="color:#d32f2f;">*</span></label>
                <textarea name="descripcion" id="descripcion" required placeholder="Describe el hallazgo con detalle"></textarea>
            </div>

            <div class="hallazgo-group">
                <label for="gravedad">Gravedad <span style="color:#d32f2f;">*</span></label>
                <select name="gravedad" id="gravedad" required>
                    <option value="" disabled selected>Seleccione gravedad</option>
                    <option value="Crítica">Crítica</option>
                    <option value="Alta">Alta</option>
                    <option value="Media">Media</option>
                    <option value="Baja">Baja</option>
                </select>
            </div>

            <div class="hallazgo-group">
                <label for="responsable">Responsable <span style="color:#d32f2f;">*</span></label>
                <select name="responsable" id="responsable" required>
                    <option value="" disabled selected>Seleccione responsable</option>
                    <?php
                    include("../conex.php");
                    $res = mysqli_query($conn, "SELECT id, nombre FROM responsables ORDER BY nombre ASC");
                    while ($row = mysqli_fetch_assoc($res)) {
                        echo "<option value='" . htmlspecialchars($row['id'], ENT_QUOTES) . "'>" . htmlspecialchars($row['nombre']) . "</option>";
                    }
                    ?>
                </select>
            </div>


            <div class="hallazgo-group">
                <label for="fecha">Fecha <span style="color:#d32f2f;">*</span></label>
                <input type="date" name="fecha" id="fecha" required>
            </div>

            <div class="hallazgo-group">
                <label for="estado">Estado <span style="color:#d32f2f;">*</span></label>
                <select name="estado" id="estado" required>
                    <option value="" disabled selected>Seleccione estado</option>
                    <option value="Pendiente">Pendiente</option>
                    <option value="En proceso">En proceso</option>
                    <option value="Cerrado">Cerrado</option>
                    <option value="Abierto">Abierto</option>
                </select>
            </div>

            <div class="hallazgo-group">
                <label for="accion_correctiva">Acción Correctiva</label>
                <input type="text" name="accion_correctiva" id="accion_correctiva" placeholder="Ej: Revisar procedimiento">
            </div>

            <div class="hallazgo-group evidencia">
                <label for="evidencia">Evidencia (opcional)</label>
                <input type="file" name="evidencia" id="evidencia" class="hallazgo-file" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
            </div>

        </div>

        <button type="submit" class="hallazgo-submit">Registrar Hallazgo</button>
    </form>
    <div id="mensajes"></div>
</div>


