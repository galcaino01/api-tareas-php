<?php
require_once 'conexion.php';

// Método DELETE
if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    responder(['error' => 'Método no permitido'], 405);
}

$conexion = conectar();
if (!$conexion) exit();

// Obtener datos del body
$datos = obtenerBody();

// Validar ID
if (empty($datos['id'])) {
    responder(['error' => 'El campo "id" es requerido'], 400);
}

$id = (int)$datos['id'];

// Verificar que la tarea existe
$verificar = $conexion->query("SELECT id FROM tareas WHERE id = $id");
if ($verificar->num_rows === 0) {
    $conexion->close();
    responder(['error' => 'Tarea no encontrada'], 404);
}

// Eliminar tarea
$sql = "DELETE FROM tareas WHERE id = $id";

if ($conexion->query($sql) === TRUE) {
    $conexion->close();
    responder([
        'mensaje' => 'Tarea eliminada exitosamente',
        'datos' => ['id' => $id]
    ]);
} else {
    $conexion->close();
    responder(['error' => 'Error al eliminar: ' . $conexion->error], 500);
}
?>
