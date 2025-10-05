<?php
// auth_register.php
require 'includes/config.php';
require 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: registro.php'); exit;
}

$nombre = trim($_POST['nombre'] ?? '');
$numero = trim($_POST['numero_identificacion'] ?? '');
$correo = trim($_POST['correo'] ?? '');
$contraseña = $_POST['contraseña'] ?? '';
$contraseña_confirm = $_POST['contraseña_confirm'] ?? '';

if ($contraseña !== $contraseña_confirm) {
    flash('error', 'Las contraseñas no coinciden.');
    header('Location: registro.php'); exit;
}

// validaciones simples
if (!$nombre || !$numero || !$correo || !$contraseña) {
    flash('error', 'Por favor completa todos los campos.');
    header('Location: registro.php'); exit;
}
 
try {
    // comprobar correo o id duplicados
    $stmt = $pdo->prepare("SELECT id FROM usuarioss WHERE correo = ? OR numero_identificacion = ? LIMIT 1");
    $stmt->execute([$correo, $numero]);
    if ($stmt->fetch()) {
        flash('error', 'Correo o número de identificación ya registrado.');
        header('Location: registro.php'); exit;
    }

    $hash = password_hash($contraseña, PASSWORD_DEFAULT);
    $sql = "INSERT INTO usuarioss (nombre, numero_identificacion, correo, contraseña) 
        VALUES (:nombre, :numero_identificacion, :correo, :contrasena)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
    ':nombre' => $nombre,
    ':numero_identificacion' => $numero,
    ':correo' => $correo,
    ':contrasena' => $hash
]);

    flash('success', 'Usuario creado correctamente. Ya puedes iniciar sesión.');
    header('Location: login.php'); exit;

} catch (Exception $e) {
    flash('error', 'Error al crear usuario: ' . $e->getMessage());
    header('Location: registro.php'); exit;
}
 