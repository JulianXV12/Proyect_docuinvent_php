<?php
// Funciones comunes 
require 'includes/functions.php'; ?>
<!doctype html>
<html lang="es"><head><meta charset="utf-8"><title>Nueva contraseña</title>
<link rel="stylesheet" href="assets/css/Diseño_Compartido.css"></head>
<body>
<div class="login-container">
  <img src="img/DocuInvent_Solutions.jpg" class="logo" alt="logo">
  <h1>Crear Nueva Contraseña</h1>

  <?php if ($err = flash('error')): ?><div class="alert error"><?=htmlspecialchars($err)?></div><?php endif; ?>

  <form method="POST" action="password_reset.php">
    <div class="input-group">
      <label for="password">Nueva Contraseña:</label>
      <input type="password" id="password" name="password" required>
    </div>
    <div class="input-group">
      <label for="password_confirm">Confirmar Contraseña:</label>
      <input type="password" id="password_confirm" name="password_confirm" required>
    </div>
    <button type="submit">Guardar Contraseña</button>
  </form>
</div>
</body></html>
 