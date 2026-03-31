# 📋 Sistema de Tareas — PHP Puro

Sistema CRUD de gestión de tareas desarrollado en **PHP puro** (sin frameworks), con almacenamiento en **MySQL** y una interfaz limpia y responsive.

## Características

- **Crear** tareas con título, descripción y estado
- **Listar** todas las tareas en una tabla ordenada por fecha
- **Editar** tareas existentes con formulario pre-llenado
- **Eliminar** tareas con confirmación antes de borrar
- **Ver** el detalle completo de cada tarea
- **Validaciones** en el servidor (campos obligatorios, longitud máxima, estados válidos)
- **Badges de estado** con colores visuales (pendiente, en progreso, completada)
- **Protección contra XSS** con `htmlspecialchars()`
- **Protección contra inyección SQL** con sentencias preparadas (PDO)

## Tecnologías

| Tecnología | Uso |
|---|---|
| PHP 8+ | Lógica del servidor |
| MySQL / MariaDB | Base de datos |
| PDO | Conexión segura a la BD |
| HTML5 | Estructura de las páginas |
| CSS3 | Estilos y diseño responsive |

## Requisitos

- [XAMPP](https://www.apachefriends.org/) (o cualquier servidor con PHP y MySQL)
- PHP 8.0 o superior
- MySQL 5.7+ / MariaDB 10.3+

## Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/tu-usuario/sistema-de-tareas.git
```

### 2. Crear la base de datos

Abre **phpMyAdmin** (`http://localhost/phpmyadmin`) o la consola de MySQL y ejecuta:

```sql
CREATE DATABASE IF NOT EXISTS sistema_tareas
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE sistema_tareas;

CREATE TABLE tareas (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    descripcion TEXT,
    estado VARCHAR(20) DEFAULT 'pendiente',
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

### 3. Configurar la conexión

Abre `includes/conexion.php` y verifica que los datos coincidan con tu entorno:

```php
$host     = 'localhost';
$dbname   = 'sistema_tareas';
$usuario  = 'root';
$password = '';  // Vacío por defecto en XAMPP
```

### 4. Iniciar el servidor

Asegúrate de que **MySQL esté corriendo** desde XAMPP, luego ejecuta:

```bash
php -S localhost:8000
```

Abre tu navegador en `http://localhost:8000`

## Estructura del Proyecto

```
sistema-de-tareas/
│
├── index.php              # Lista de tareas (página principal)
├── crear.php              # Formulario para crear una tarea
├── editar.php             # Formulario para editar una tarea
├── eliminar.php           # Lógica para eliminar una tarea
├── ver.php                # Detalle de una tarea
│
├── includes/
│   ├── conexion.php       # Conexión PDO a MySQL
│   ├── funciones.php      # Funciones CRUD y validaciones
│   ├── header.php         # Encabezado HTML reutilizable
│   └── footer.php         # Pie de página HTML reutilizable
│
├── css/
│   └── estilos.css        # Estilos de la aplicación
│
└── README.md
```

## Funciones CRUD

| Función | Descripción |
|---|---|
| `obtenerTareas($pdo)` | Obtiene todas las tareas ordenadas por fecha |
| `obtenerTarea($pdo, $id)` | Obtiene una tarea específica por su ID |
| `crearTarea($pdo, $titulo, $descripcion, $estado)` | Inserta una nueva tarea |
| `actualizarTarea($pdo, $id, $titulo, $descripcion, $estado)` | Actualiza una tarea existente |
| `eliminarTarea($pdo, $id)` | Elimina una tarea por su ID |
| `validarTarea($titulo, $descripcion, $estado)` | Valida los datos antes de guardar |

## Validaciones

- El **título** es obligatorio, mínimo 3 caracteres, máximo 100
- La **descripción** es opcional, máximo 500 caracteres
- El **estado** debe ser: `pendiente`, `en progreso` o `completada`

## Autor

**Carlos Andrade** — 2026
