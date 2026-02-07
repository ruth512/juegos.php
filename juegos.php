<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

// Lista de juegos (simulada)
$juegos = [
    ["id" => 1, "nombre" => "Minecraft", "categoria" => "Aventura"],
    ["id" => 2, "nombre" => "Free Fire", "categoria" => "Acción"],
    ["id" => 3, "nombre" => "FIFA 24", "categoria" => "Deportes"],
    ["id" => 4, "nombre" => "Fortnite", "categoria" => "Battle Royale"]
];

// Obtener método HTTP
$method = $_SERVER['REQUEST_METHOD'];

// Obtener parámetro id si existe
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

// Función para buscar un juego por id
function buscarJuego($juegos, $id) {
    foreach ($juegos as $juego) {
        if ($juego["id"] == $id) {
            return $juego;
        }
    }
    return null;
}

// Manejo de métodos
switch ($method) {

    // Obtener juegos
    case "GET":
        if ($id) {
            $juego = buscarJuego($juegos, $id);

            if ($juego) {
                echo json_encode($juego);
            } else {
                echo json_encode(["error" => "Juego no encontrado"]);
            }
        } else {
            echo json_encode($juegos);
        }
        break;

    // Agregar juego
    case "POST":
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data["nombre"]) || !isset($data["categoria"])) {
            echo json_encode(["error" => "Faltan datos: nombre y categoria"]);
            exit;
        }

        $nuevoJuego = [
            "id" => count($juegos) + 1,
            "nombre" => $data["nombre"],
            "categoria" => $data["categoria"]
        ];

        echo json_encode([
            "mensaje" => "Juego agregado correctamente",
            "juego" => $nuevoJuego
        ]);
        break;

    // Actualizar juego
    case "PUT":
        if (!$id) {
            echo json_encode(["error" => "Debes enviar un id"]);
            exit;
        }

        $data = json_decode(file_get_contents("php://input"), true);

        echo json_encode([
            "mensaje" => "Juego actualizado (simulado)",
            "id" => $id,
            "datos_nuevos" => $data
        ]);
        break;

    // Eliminar juego
    case "DELETE":
        if (!$id) {
            echo json_encode(["error" => "Debes enviar un id"]);
            exit;
        }

        echo json_encode([
            "mensaje" => "Juego eliminado (simulado)",
            "id" => $id
        ]);
        break;

    default:
        echo json_encode(["error" => "Método no permitido"]);
        break;
}

?>
