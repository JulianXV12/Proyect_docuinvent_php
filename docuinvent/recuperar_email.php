<?php
//Funciones comunes 
require 'includes/functions.php'; ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Recuperar contraseña</title>
  <link rel="stylesheet" href="assets/css/Diseño_Compartido.css">
</head>
<body>
<div class="login-container">
  <img src="img/docuinvent_logo.jpg" class="logo" alt="logo">
  <h1>Recuperar Contraseña</h1>
  <p>Hemos enviado un código a tu correo electrónico. Por favor, ingrésalo para continuar.</p>

  <?php if ($err = flash('error')): ?><div class="alert error"><?=htmlspecialchars($err)?></div><?php endif; ?>
  <?php if ($msg = flash('success')): ?><div class="alert success"><?=htmlspecialchars($msg)?></div><?php endif; ?>

  <form method="POST" action="password_send.php">
    <div class="input-group">
      <label for="correo">Correo electrónico:</label>
      <input type="email" id="correo" name="correo" required>
    </div>
    <button type="submit">Enviar código de recuperación</button>
  </form>
  <div class="options">
        <a href="login.php">Iniciar Sesión</a>
      </div>
</div>
</body>
</html>
 