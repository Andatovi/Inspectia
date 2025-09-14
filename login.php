<?php
session_start();

// Si ya está logueado, lo manda al index
if (isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Login - Inspectia</title>
  <link rel="stylesheet" href="css/ini.css">
</head>
<body>

<div class="login-wrapper">
  <div class="login-card">

    <!-- Lado izquierdo -->
    <div class="login-left">
      <h1>Bienvenido a Inspectia</h1>
      <p>Accede con tus credenciales para continuar usando el sistema de inspección de calidad con IA.</p>
      <p>
        <a href="index.php" class="btn-home">⬅ Volver al Inicio</a>
      </p>
    </div>

    <!-- Lado derecho -->
    <div class="login-right">
      <img src="https://cdn-icons-png.flaticon.com/512/747/747376.png" alt="Avatar" class="avatar">
      <form action="procesar_login.php" method="POST">
        <input type="text" name="usuario" placeholder="Usuario" required>
        <input type="password" name="clave" placeholder="Contraseña" required>
        <button type="submit">Ingresar</button>
      </form>
      <div class="footer">
        <p>¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
      </div>
    </div>

  </div>
</div>

</body>
</html>
