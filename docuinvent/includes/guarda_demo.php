<?php
session_start();
require __DIR__ . '/config.php'; // conexión a BD

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['solicitar_demo'])) {
    $nombre = $_SESSION['user_name'] ?? null;
    $numero = $_SESSION['user_numero'] ?? null;
    $correo = $_SESSION['user_correo'] ?? null;

    if ($nombre && $numero && $correo) {
        try {
            $stmt = $pdo->prepare("INSERT INTO demos (nombre, numero_identificacion, correo, fecha_solicitud) 
             VALUES (:nombre, :numero, :correo, NOW())");
            $stmt->execute([
                ':nombre' => $nombre,
                ':numero' => $numero,
                ':correo' => $correo
            ]);

            // Redirigir al dashboard con mensaje
            header("Location: ../dashboard.php?demo=ok");
            exit;
        } catch (Exception $e) {
            echo "❌ Error al guardar demo: " . $e->getMessage();
        }
    } else {
        echo "⚠️ Error: faltan datos de sesión, vuelve a iniciar sesión.";
    }
}
 