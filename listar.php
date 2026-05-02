<?php
require_once 'conexion.php';

// Método GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    responder(['error' => 'Método no permitido'], 405);
}

$conexion = conectar();
if (!$conexion) exit();

// Obtener todas las tareas
$sql = "SELECT id, titulo, descripcion, completada, creado_en FROM tareas ORDER BY id DESC";
$resultado = $conexion->query($sql);

if (!$resultado) {
    responder(['error' => 'Error al consultar: ' . $conexion->error], 500);
}

$tareas = [];
while ($fila = $resultado->fetch_assoc()) {
    $tareas[] = [
        'id' => (int)$fila['id'],
        'titulo' => $fila['titulo'],
        'descripcion' => $fila['descripcion'],
        'completada' => (bool)$fila['completada'],
        'creado_en' => $fila['creado_en']
    ];
}

$conexion->close();
responder([
    'mensaje' => 'Tareas obtenidas',
    'total' => count($tareas),
    'datos' => $tareas
]);
?>
