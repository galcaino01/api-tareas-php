<?php
require_once 'conexion.php';

// Método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(['error' => 'Método no permitido'], 405);
}

$conexion = conectar();
if (!$conexion) exit();

// Obtener datos del body
$datos = obtenerBody();

// Validar campos requeridos
if (empty($datos['titulo'])) {
    responder(['error' => 'El campo "titulo" es requerido'], 400);
}

// Escapar datos para prevenir SQL Injection
$titulo = $conexion->real_escape_string($datos['titulo']);
$descripcion = isset($datos['descripcion']) ? $conexion->real_escape_string($datos['descripcion']) : '';
$completada = isset($datos['completada']) && $datos['completada'] ? 1 : 0;

// Insertar tarea
$sql = "INSERT INTO tareas (titulo, descripcion, completada) VALUES ('$titulo', '$descripcion', $completada)";

if ($conexion->query($sql) === TRUE) {
    $nuevo_id = $conexion->insert_id;

    // Obtener la tarea creada
    $resultado = $conexion->query("SELECT * FROM tareas WHERE id = $nuevo_id");
    $tarea_creada = $resultado->fetch_assoc();

    $conexion->close();
    responder([
        'mensaje' => 'Tarea creada exitosamente',
        'datos' => [
            'id' => (int)$tarea_creada['id'],
            'titulo' => $tarea_creada['titulo'],
            'descripcion' => $tarea_creada['descripcion'],
            'completada' => (bool)$tarea_creada['completada'],
            'creado_en' => $tarea_creada['creado_en']
        ]
    ], 201);
} else {
    $conexion->close();
    responder(['error' => 'Error al crear: ' . $conexion->error], 500);
}
?>
