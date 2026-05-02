<?php
require_once 'conexion.php';

// Método PUT
if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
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

// Validar titulo (requerido si se proporciona)
$campos = [];
if (isset($datos['titulo'])) {
    if (empty($datos['titulo'])) {
        responder(['error' => 'El titulo no puede estar vacío'], 400);
    }
    $campos[] = "titulo = '" . $conexion->real_escape_string($datos['titulo']) . "'";
}

// Descripción (opcional)
if (isset($datos['descripcion'])) {
    $campos[] = "descripcion = '" . $conexion->real_escape_string($datos['descripcion']) . "'";
}

// Completada (opcional)
if (isset($datos['completada'])) {
    $completada = $datos['completada'] ? 1 : 0;
    $campos[] = "completada = $completada";
}

if (empty($campos)) {
    $conexion->close();
    responder(['error' => 'No se proporcionaron campos para actualizar'], 400);
}

// Actualizar tarea
$sql = "UPDATE tareas SET " . implode(', ', $campos) . " WHERE id = $id";

if ($conexion->query($sql) === TRUE) {
    // Obtener tarea actualizada
    $resultado = $conexion->query("SELECT * FROM tareas WHERE id = $id");
    $tarea_actualizada = $resultado->fetch_assoc();

    $conexion->close();
    responder([
        'mensaje' => 'Tarea actualizada exitosamente',
        'datos' => [
            'id' => (int)$tarea_actualizada['id'],
            'titulo' => $tarea_actualizada['titulo'],
            'descripcion' => $tarea_actualizada['descripcion'],
            'completada' => (bool)$tarea_actualizada['completada'],
            'creado_en' => $tarea_actualizada['creado_en']
        ]
    ]);
} else {
    $conexion->close();
    responder(['error' => 'Error al actualizar: ' . $conexion->error], 500);
}
?>
