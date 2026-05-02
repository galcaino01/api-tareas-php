-- Crear base de datos
CREATE DATABASE IF NOT EXISTS tareas_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Usar la base de datos
USE tareas_db;

-- Crear tabla tareas
CREATE TABLE IF NOT EXISTS tareas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    descripcion TEXT,
    completada TINYINT(1) DEFAULT 0,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insertar datos de prueba
INSERT INTO tareas (titulo, descripcion, completada) VALUES
('Comprar leche', 'Ir al supermercado', 0),
('Estudiar PHP', 'Practicar conexiones a MySQL', 1),
('Hacer ejercicio', '30 minutos de cardio', 0);
