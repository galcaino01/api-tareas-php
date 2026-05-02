# API de Tareas - PHP + MySQL

API RESTful para gestión de tareas construida con PHP y MySQL.

## Tecnologías

- PHP 8+
- MySQL/MariaDB
- XAMPP

## Instalación

1. Copiar esta carpeta a `C:/xampp/htdocs/proyecto1-api/`
2. Ejecutar el SQL en `database.sql` desde phpMyAdmin
3. Iniciar Apache y MySQL desde XAMPP Control Panel

## Endpoints

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | /listar.php | Listar todas las tareas |
| POST | /crear.php | Crear nueva tarea |
| PUT | /actualizar.php | Actualizar tarea existente |
| DELETE | /eliminar.php | Eliminar tarea |

## Probar

- Navegador: `http://localhost/proyecto1-api/listar.php`
- VS Code: Extension REST Client (archivo pruebas.http)
- Postman: Importar requests

## Autor

galcaino01
