<?php
header("Content-Type: application/json");
require_once "db.php";

// Obtener el método HTTP
$method = $_SERVER["REQUEST_METHOD"];

// Obtener el ID si viene por URL -> api.php?id=3
$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;

switch ($method) {

    // =================== GET ===================
    case "GET":
        if ($id > 0) {
            // Obtener un usuario
            $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id_usuario = ?");
            $stmt->execute([$id]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            // Obtener todos
            $stmt = $pdo->query("SELECT * FROM usuarios");
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        echo json_encode($data);
        break;


    // =================== POST ===================
    case "POST":
        $input = json_decode(file_get_contents("php://input"), true);

        if (!isset($input["nombres"]) || !isset($input["contacto"])) {
            echo json_encode(["error" => "Faltan datos"]);
            exit;
        }

        $stmt = $pdo->prepare("INSERT INTO usuarios (nombres, contacto) VALUES (?, ?)");
        $stmt->execute([$input["nombres"], $input["contacto"]]);

        echo json_encode(["mensaje" => "Usuario creado"]);
        break;


    // =================== PUT ===================
    case "PUT":
        if ($id === 0) {
            echo json_encode(["error" => "ID requerido"]);
            exit;
        }

        $input = json_decode(file_get_contents("php://input"), true);

        $stmt = $pdo->prepare("UPDATE usuarios SET nombres=?, contacto=? WHERE id_usuario=?");
        $stmt->execute([$input["nombres"], $input["contacto"], $id]);

        echo json_encode(["mensaje" => "Usuario actualizado"]);
        break;


    // =================== DELETE ===================
    case "DELETE":
        if ($id === 0) {
            echo json_encode(["error" => "ID requerido"]);
            exit;
        }

        $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id_usuario=?");
        $stmt->execute([$id]);

        echo json_encode(["mensaje" => "Usuario eliminado"]);
        break;


    default:
        echo json_encode(["error" => "Método no soportado"]);
        break;
}
?>
