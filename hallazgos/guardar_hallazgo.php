<?php
session_start();
header('Content-Type: application/json');
include("../conex.php");

// Validaciones iniciales
$errores = [];

$descripcion = trim($_POST['descripcion'] ?? '');
$gravedad = $_POST['gravedad'] ?? '';
$id_responsable = intval($_POST['responsable'] ?? 0);
$fecha = $_POST['fecha'] ?? '';
$estado = $_POST['estado'] ?? '';
$accion_correctiva = trim($_POST['accion_correctiva'] ?? '');
$evidencia_nombre = '';
$usuario_registra = $_SESSION['usuario'];

// Validaciones
if (empty($descripcion)) $errores[] = "La descripción es obligatoria.";
if (!in_array($gravedad, ['Crítica', 'Alta', 'Media', 'Baja'])) $errores[] = "Gravedad inválida.";
if ($id_responsable <= 0) $errores[] = "Responsable inválido.";
if (empty($fecha)) $errores[] = "La fecha es obligatoria.";
if (!in_array($estado, ['Pendiente', 'En proceso', 'Cerrado', 'Abierto'])) $errores[] = "Estado inválido.";

// Procesar evidencia si se envió archivo
if (isset($_FILES['evidencia']) && $_FILES['evidencia']['error'] === UPLOAD_ERR_OK) {
    $archivo_tmp = $_FILES['evidencia']['tmp_name'];
    $nombre_original = basename($_FILES['evidencia']['name']);
    $ext = strtolower(pathinfo($nombre_original, PATHINFO_EXTENSION));
    $ext_permitidas = ['jpg','jpeg','png','pdf','doc','docx'];

    if (!in_array($ext, $ext_permitidas)) {
        $errores[] = "Tipo de archivo no permitido para la evidencia.";
    } else {
        $nuevo_nombre = uniqid('evidencia_') . '.' . $ext;
        $destino = "../evidencias/" . $nuevo_nombre;

        if (!move_uploaded_file($archivo_tmp, $destino)) {
            $errores[] = "Error al subir el archivo de evidencia.";
        } else {
            $evidencia_nombre = $nuevo_nombre;
        }
    }
}

if (!empty($errores)) {
    echo json_encode(['exito' => false, 'errores' => $errores]);
    exit();
}

// Preparar y ejecutar insert
$query = "INSERT INTO hallazgos (descripcion, gravedad, id_responsable, fecha, estado, accion_correctiva, evidencia, usuario_registra) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $query);

if (!$stmt) {
    echo json_encode(['exito' => false, 'errores' => ['Error al preparar la consulta SQL.']]);
    exit();
}

mysqli_stmt_bind_param($stmt, "ssisssss", $descripcion, $gravedad, $id_responsable, $fecha, $estado, $accion_correctiva, $evidencia_nombre, $usuario_registra);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['exito' => true, 'mensaje' => 'Hallazgo registrado correctamente.']);
} else {
    echo json_encode(['exito' => false, 'errores' => ['Error al guardar el hallazgo en la base de datos.']]);
}
exit();
