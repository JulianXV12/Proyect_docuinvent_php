<?php
// password_send.php
require 'includes/config.php';
require 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: recuperar_email.php'); exit;
}

$correo = trim($_POST['correo'] ?? '');
if (!$correo) {
    flash('error', 'Escribe tu correo.');
    header('Location: recuperar_email.php'); exit;
}

$stmt = $pdo->prepare("SELECT id FROM usuarios WHERE correo = ? LIMIT 1");
$stmt->execute([$correo]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) {
    flash('error', 'No existe usuario con ese correo.');
    header('Location: recuperar_email.php'); exit;
}

// Generar código demo y guardarlo en sesión
$code = rand(100000, 999999);
$_SESSION['password_reset_code'] = $code;
$_SESSION['password_reset_email'] = $correo;

// En producción enviar correo. Aquí redirect al paso 2 con mensaje.
flash('success', "Código enviado (demo): $code");
header('Location: codigo.php'); exit;
