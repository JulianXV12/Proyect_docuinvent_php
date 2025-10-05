<?php
// auth_login.php
require 'includes/config.php';
require 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php'); exit;
}

$correo = trim($_POST['correo'] ?? '');
$contraseña = $_POST['contraseña'] ?? '';

if (!$correo || !$contraseña) {
    flash('error', 'Completa correo y contraseña.');
    header('Location: login.php'); exit;
}

try {
    $stmt = $pdo->prepare("SELECT id, nombre, numero_identificacion, correo, contraseña 
    FROM usuarioss WHERE correo = ? LIMIT 1");
    $stmt->execute([$correo]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
    if (password_verify($contraseña, $user['contraseña'])) {
        // login correcto
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['nombre'];
        $_SESSION['user_numero'] = $user['numero_identificacion'];
        $_SESSION['user_correo'] = $user['correo'];


        flash('success', 'Inicio de sesión exitoso.');
        header('Location: dashboard.php');
        exit;
    } else {
        flash('error', 'Contraseña incorrecta.');
        header('Location: login.php');
        exit;
    }
} else {
    flash('error', 'No se encuentra un usuario registrado con ese correo.');
    header('Location: login.php');
    exit;
}
     

} catch (Exception $e) {
    flash('error', 'Error: ' . $e->getMessage());
    header('Location: login.php'); exit;
}
 