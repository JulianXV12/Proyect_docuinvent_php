<?php
//Funciones comunes 
require 'includes/functions.php'; ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Registro - DocuInvent</title>
  <link rel="stylesheet" href="assets/css/Diseño_Compartido.css">
</head>
<body>
  <div class="login-container">
    <img src="img/DocuInvent_Solutions.jpg" alt="Logo" class="logo">
    <h1>Registro de Usuario</h1>

    <?php if ($msg = flash('success')): ?>
      <div class="alert success"><?=htmlspecialchars($msg)?></div>
    <?php endif; ?>
    <?php if ($err = flash('error')): ?>
      <div class="alert error"><?=htmlspecialchars($err)?></div>
    <?php endif; ?>

    <form id="formRegistro" method="POST" action="auth_register.php">
      <div class="input-group">
        <label for="nombre">Nombre completo:</label>
        <input type="text" id="nombre" name="nombre" required>
      </div>
      <div class="input-group">
        <label for="numero_identificacion">Número de identificación:</label>
        <input type="text" id="numero_identificacion" name="numero_identificacion" required>
      </div>
      <div class="input-group">
        <label for="correo">Correo electrónico:</label>
        <input type="email" id="correo" name="correo" required>
      </div>
      <div class="input-group">
        <label for="contraseña">Contraseña:</label>
        <input type="password" id="contraseña" name="contraseña" required>
      </div>
      <div class="input-group">
        <label for="contraseña_confirm">Confirmar contraseña:</label>
        <input type="password" id="contraseña_confirm" name="contraseña_confirm" required>
      </div>

      <button type="submit">Registrarse</button>
      <div class="options">
        <a href="login.php">¿Ya tienes cuenta? Inicia sesión</a>
      </div>
    </form>
  </div>
 
  <script src="assets/js/app.js"></script>
</body>
</html>
 