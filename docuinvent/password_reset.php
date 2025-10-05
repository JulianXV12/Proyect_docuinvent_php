<?php
// password_reset.php
require 'includes/config.php';
require 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: nueva_password.php'); exit;
}

$pass = $_POST['password'] ?? '';
$pass2 = $_POST['password_confirm'] ?? '';

if ($pass !== $pass2) {
    flash('error', 'Las contraseñas no coinciden.');
    header('Location: nueva_password.php'); exit;
}

$email = $_SESSION['password_reset_email'] ?? '';
if (!$email) {
    flash('error', 'No hay proceso de recuperación en curso.');
    header('Location: recuperar_email.php'); exit;
}

// Actualizar contraseña
$hash = password_hash($pass, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("UPDATE usuarios SET password = ? WHERE correo = ?");
$stmt->execute([$hash, $email]);

// limpiar sesión del reset
unset($_SESSION['password_reset_code']);
unset($_SESSION['password_reset_email']);

flash('success', 'Contraseña actualizada. Ya puedes iniciar sesión.');
header('Location: login.php'); exit;
