<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=UTF-8");

// Manejar preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'tareas_db');
define('DB_USER', 'root');
define('DB_PASS', '');

/**
 * Conectar a la base de datos
 * @return mysqli|null
 */
function conectar() {
    try {
        $conexion = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($conexion->connect_error) {
            http_response_code(500);
            echo json_encode(['error' => 'Error de conexión: ' . $conexion->connect_error]);
            return null;
        }

        $conexion->set_charset('utf8mb4');
        return $conexion;
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
        return null;
    }
}

/**
 * Enviar respuesta JSON
 */
function responder($datos, $codigo = 200) {
    http_response_code($codigo);
    echo json_encode($datos);
    exit();
}

/**
 * Obtener datos del body (para PUT y DELETE)
 */
function obtenerBody() {
    $body = file_get_contents('php://input');
    return json_decode($body, true);
}
?>
