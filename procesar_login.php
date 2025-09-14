<?php
session_start();
include("conex.php");

// Recibir datos
$usuario = $_POST['usuario'] ?? '';
$clave   = $_POST['clave'] ?? '';

$sql = "SELECT * FROM usuarios WHERE usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $usuario);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    // Verificar la contraseña
    if (password_verify($clave, $row['clave'])) {
        $_SESSION['usuario'] = $row['usuario'];
        header("Location: index.php");
        exit();
    } else {
        echo "Contraseña incorrecta. <a href='login.php'>Intentar de nuevo</a>";
    }
} else {
    echo "Usuario no encontrado. <a href='login.php'>Intentar de nuevo</a>";
}

$stmt->close();
$conn->close();
?>
