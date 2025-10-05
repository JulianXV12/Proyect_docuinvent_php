<?php
session_start();
require __DIR__ . '/config.php'; // conexión a la BD

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre  = trim($_POST['nombre'] ?? '');
    $correo  = trim($_POST['correo'] ?? '');
    $asunto  = trim($_POST['asunto'] ?? '');
    $mensaje = trim($_POST['mensaje'] ?? '');

    if ($nombre && $correo && $asunto && $mensaje) {
        try {
            $stmt = $pdo->prepare("INSERT INTO contacto (nombre, correo, asunto, mensaje, enviado_en) 
                                   VALUES (:nombre, :correo, :asunto, :mensaje, NOW())");
            $stmt->execute([
                ':nombre'  => $nombre,
                ':correo'  => $correo,
                ':asunto'  => $asunto,
                ':mensaje' => $mensaje
            ]);

            header("Location: ../contacto.php?ok=1");
            exit;
        } catch (Exception $e) {
            echo "❌ Error al guardar: " . $e->getMessage();
        }
    } else {
        header("Location: ../contacto.php?error=1");
        exit;
    }
}
 
