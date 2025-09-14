<?php
session_start();
include("conex.php");

// Solo acept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: registro.php");
    exit();
}

// Recibir datos del formulario
$usuario = trim($_POST['usuario'] ?? '');
$clave   = $_POST['clave'] ?? '';

if ($usuario === '' || $clave === '') {
    echo "Debes completar todos los campos. <a href='registro.php'>Volver</a>";
    exit();
}

// Encriptar la contraseña
$clave_hash = password_hash($clave, PASSWORD_DEFAULT);

// Comprobar si el usuario ya existe
$sql = "SELECT id FROM usuarios WHERE usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $usuario);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "El usuario ya existe. <a href='registro.php'>Intentar de nuevo</a>";
    exit();
}
$stmt->close();

// Insertar usuario nuevo
$sql = "INSERT INTO usuarios (usuario, clave) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $usuario, $clave_hash);

if ($stmt->execute()) {
    $_SESSION['usuario'] = $usuario;
    header("Location: index.php");
    exit();
} else {
    echo "Error al registrar usuario: " . $conn->error;
}

$stmt->close();
$conn->close();
?>
