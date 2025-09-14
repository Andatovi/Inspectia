<?php
session_start();
header('Content-Type: application/json');
include("../conex.php");

// Validar sesión
if (!isset($_SESSION['usuario'])) {
    echo json_encode(['exito' => false, 'errores' => ['Sesión no válida.']]);
    exit();
}

$id             = intval($_POST['id'] ?? 0);
$respuesta      = trim($_POST['respuesta'] ?? '');
$estadoNuevo    = $_POST['estado'] ?? '';
$id_responsable = intval($_POST['id_responsable'] ?? 0);
$usuario        = $_SESSION['usuario'];
$errores        = [];

// Validaciones
if ($id <= 0) $errores[] = "ID inválido.";
if (!in_array($estadoNuevo, ['Pendiente', 'En proceso', 'Cerrado', 'Abierto'])) {
    $errores[] = "Estado inválido.";
}
if ($id_responsable <= 0) $errores[] = "Responsable inválido.";

if (!empty($errores)) {
    echo json_encode(['exito' => false, 'errores' => $errores]);
    exit();
}

//  Obtener datos anteriores antes de actualizar
$sql_prev = "SELECT h.estado, r.nombre AS responsable
             FROM hallazgos h
             LEFT JOIN responsables r ON h.id_responsable = r.id
             WHERE h.id=?";
$stmt_prev = mysqli_prepare($conn, $sql_prev);
mysqli_stmt_bind_param($stmt_prev, "i", $id);
mysqli_stmt_execute($stmt_prev);
$result_prev = mysqli_stmt_get_result($stmt_prev);
$prev = mysqli_fetch_assoc($result_prev);

$estadoAnterior      = $prev['estado'] ?? null;
$responsableAnterior = $prev['responsable'] ?? null;

//  Obtener nombre del nuevo responsable
$sql_resp = "SELECT nombre FROM responsables WHERE id=?";
$stmt_resp = mysqli_prepare($conn, $sql_resp);
mysqli_stmt_bind_param($stmt_resp, "i", $id_responsable);
mysqli_stmt_execute($stmt_resp);
$result_resp = mysqli_stmt_get_result($stmt_resp);
$responsableNuevo = mysqli_fetch_assoc($result_resp)['nombre'] ?? null;

//  Actualizar hallazgo
$sql_update = "UPDATE hallazgos SET estado=?, id_responsable=? WHERE id=?";
$stmt = mysqli_prepare($conn, $sql_update);
mysqli_stmt_bind_param($stmt, "sii", $estadoNuevo, $id_responsable, $id);
mysqli_stmt_execute($stmt);

//  Insertar seguimiento (log)
$sql_insert = "INSERT INTO seguimiento_hallazgos 
    (id_hallazgo, usuario, fecha, respuesta, 
     estado_anterior, estado_nuevo, responsable_anterior, responsable_nuevo) 
    VALUES (?, ?, NOW(), ?, ?, ?, ?, ?)";
$stmt2 = mysqli_prepare($conn, $sql_insert);
mysqli_stmt_bind_param(
    $stmt2,
    "issssss",
    $id,
    $usuario,
    $respuesta,
    $estadoAnterior,
    $estadoNuevo,
    $responsableAnterior,
    $responsableNuevo
);
mysqli_stmt_execute($stmt2);

echo json_encode([
    'exito'   => true,
    'mensaje' => 'Hallazgo actualizado correctamente con historial.'
]);
exit();
