<?php 
// Cargamos funciones comunes (sesiones, flash messages, etc.)
require 'includes/functions.php'; ?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Verificación de Código</title>
<link rel="stylesheet" href="assets/css/Diseño_Compartido.css"></head>
<body>
<div class="login-container">
  <img src="img/DocuInvent_Solutions.jpg" class="logo" alt="logo">
  <h1>Verificación de Código</h1>

  <?php if ($err = flash('error')): ?><div class="alert error"><?=htmlspecialchars($err)?></div><?php endif; ?>
  <?php if ($msg = flash('success')): ?><div class="alert success"><?=htmlspecialchars($msg)?></div><?php endif; ?>

  <form method="POST" action="password_verify.php">
    <div class="input-group">
      <label for="codigo">Código de verificación:</label>
      <input type="text" id="codigo" name="codigo" required>
    </div>
    <button type="submit">Verificar Código</button>
  </form>
</div>
</body>
</html>
 