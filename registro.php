<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro de Usuario - Inspectia</title>
  <link rel="stylesheet" href="css/ini.css"> <!-- mismo CSS que login -->
</head>
<body>
  <div class="login-wrapper">
    <div class="login-card">
      
      <!-- Columna izquierda -->
      <div class="login-left">
        <h1>Crear Cuenta</h1>
        <p>
          Regístrate para poder acceder al sistema y disfrutar de todos los servicios disponibles.  
          Completa tus datos para continuar.
        </p>
        <a href="index.php" class="btn-home">⬅ Volver al Inicio</a>
      </div>

      <!-- Columna derecha -->
      <div class="login-right">
        <img src="https://cdn-icons-png.flaticon.com/512/747/747376.png" alt="avatar" class="avatar">

        <form action="procesar_registro.php" method="POST">
          <input type="text" name="usuario" placeholder="Usuario" required>
          <input type="password" name="clave" placeholder="Contraseña" required>
          <button type="submit">Registrarme</button>
        </form>

        <div class="footer">
          ¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a>
        </div>
      </div>

    </div>
  </div>
</body>
</html>
