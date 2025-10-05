<?php
header("Content-Type: application/json; charset=UTF-8");

require __DIR__ . '/../includes/config.php'; // conexión PDO

$method = $_SERVER['REQUEST_METHOD'];

// Crear usuario (POST)
if ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    if (!empty($data['nombre']) && !empty($data['numero_identificacion']) && !empty($data['correo']) && !empty($data['contraseña'])) {
        try {
            $hash = password_hash($data['contraseña'], PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO usuarioss (nombre, numero_identificacion, correo, contraseña) 
                                   VALUES (:nombre, :numero, :correo, :contrasena)");
            $stmt->execute([
                ':nombre' => $data['nombre'],
                ':numero' => $data['numero_identificacion'],
                ':correo' => $data['correo'],
                ':contrasena' => $hash
            ]);
            echo json_encode(["message" => "✅ Usuario creado con éxito"]);
        } catch (Exception $e) {
            echo json_encode(["error" => $e->getMessage()]);
        }
    } else {
        echo json_encode(["error" => "Faltan campos obligatorios"]);
    }
}

// Leer usuarios (GET)
elseif ($method === 'GET') {
    if (isset($_GET['id'])) {
        $stmt = $pdo->prepare("SELECT id, nombre, numero_identificacion, correo FROM usuarioss WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        echo json_encode($user ?: ["error" => "Usuario no encontrado"]);
    } else {
        $stmt = $pdo->query("SELECT id, nombre, numero_identificacion, correo FROM usuarioss");
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($users);
    }
}

// Actualizar usuario (PUT)
elseif ($method === 'PUT') {
    $data = json_decode(file_get_contents("php://input"), true);
    if (!empty($data['id']) && !empty($data['nombre']) && !empty($data['correo'])) {
        $stmt = $pdo->prepare("UPDATE usuarioss SET nombre = :nombre, correo = :correo WHERE id = :id");
        $stmt->execute([
            ':nombre' => $data['nombre'],
            ':correo' => $data['correo'],
            ':id'     => $data['id']
        ]);
        echo json_encode(["message" => "✅ Usuario actualizado"]);
    } else {
        echo json_encode(["error" => "Faltan datos para actualizar"]);
    }
}

// Eliminar usuario (DELETE)
elseif ($method === 'DELETE') {
    $data = json_decode(file_get_contents("php://input"), true);
    if (!empty($data['id'])) {
        $stmt = $pdo->prepare("DELETE FROM usuarioss WHERE id = ?");
        $stmt->execute([$data['id']]);
        echo json_encode(["message" => "🗑️ Usuario eliminado"]);
    } else {
        echo json_encode(["error" => "Falta el ID del usuario"]);
    }
}

else {
    echo json_encode(["error" => "Método no soportado"]);
}
