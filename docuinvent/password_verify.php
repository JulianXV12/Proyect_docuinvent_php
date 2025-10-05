<?php
// password_verify.php
require 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: codigo.php'); exit;
}
$codigo = trim($_POST['codigo'] ?? '');
if (empty($_SESSION['password_reset_code']) || $codigo != $_SESSION['password_reset_code']) {
    flash('error', 'Código incorrecto.');
    header('Location: codigo.php'); exit;
}

// OK, ir al form de cambiar contraseña
header('Location: nueva_password.php'); exit;
