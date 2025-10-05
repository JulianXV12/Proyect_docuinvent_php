<?php 
// Importamos funciones comunes (manejo de sesión, flash messages, etc.)
require 'includes/functions.php'; ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Login - DocuInvent</title>
  <link rel="stylesheet" href="assets/css/Diseño_Compartido.css">
</head>
<body>
  <div class="login-container">
    <img src="img/DocuInvent_Solutions.jpg" alt="Logo" class="logo">
    <h1>Iniciar Sesión</h1>

    <?php if ($msg = flash('success')): ?>
      <div class="alert success"><?=htmlspecialchars($msg)?></div>
    <?php endif; ?>
    <?php if ($err = flash('error')): ?>
      <div class="alert error"><?=htmlspecialchars($err)?></div>
    <?php endif; ?>

    <form method="POST" action="auth_login.php">
      <div class="input-group">
        <label for="correo">Correo electrónico:</label>
        <input type="email" id="correo" name="correo" required>
      </div>
      <div class="input-group">
        <label for="contraseña">Contraseña:</label>
        <input type="password" id="contraseña" name="contraseña" required>
      </div>
      <div class="options">
        <button type="submit">Ingresar</button>
      </div>
      <div class="options">
        <a href="recuperar_email.php">¿Olvidó su contraseña?</a>
        <a href="registro.php">Registrarse</a>
      </div>
    </form>
  </div>

</body>
</html>
  