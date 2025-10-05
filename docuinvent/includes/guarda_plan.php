<?php
session_start();
require 'config.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['plan'])) {
    $plan = $_POST['plan'];

    $nombre = $_SESSION['user_name'] ?? null;
    $numero = $_SESSION['user_numero'] ?? null;
    $correo = $_SESSION['user_correo'] ?? null;

    if ($nombre && $numero && $correo) {
        try {
            $stmt = $pdo->prepare("INSERT INTO pedidos 
                (nombre, numero_identificacion, correo, plan, fecha) 
                VALUES (:nombre, :numero, :correo, :plan, NOW())");

            $stmt->execute([
                ':nombre' => $nombre,
                ':numero' => $numero,
                ':correo' => $correo,
                ':plan'   => $plan
            ]);

            header("Location: ../dashboard.php?plan=$plan");
            exit;
        } catch (Exception $e) {
            echo "❌ Error SQL: " . $e->getMessage();
        }
    } else {
        echo "⚠️ Error: faltan variables de sesión. Vuelve a iniciar sesión.";
    }
}
?>
 
