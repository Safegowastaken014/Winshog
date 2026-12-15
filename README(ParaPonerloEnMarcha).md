# Winshog Studio

Web de una desarrolladora de videojuegos ficticia. Proyecto final.

## Cómo ponerlo en marcha

1. Copiar el proyecto en `C:\xampp\htdocs\winshog`.
2. Encender **Apache** y **MySQL** en el panel de XAMPP.
3. Abrir `http://localhost/phpmyadmin`, ir a la pestaña **SQL**, pegar el contenido de `sql/base_de_datos.sql` y pulsar **Continuar**.
4. Abrir `http://localhost/winshog/index.php`.

## Estructura

- `includes/header.php` y `includes/footer.php`: nav y footer comunes. El nav cambia si hay sesión iniciada.
- `includes/conexion.php`: conexión a la base de datos.
- `CSS/comun.css`: estilos compartidos. Cada página carga además su propio CSS.
- `sql/base_de_datos.sql`: crea la base de datos y la tabla de usuarios.

## Cómo crear una página nueva

Todas las páginas deben ser `.php` y seguir esta plantilla:

1. `<?php session_start(); ?>` en la línea 1.
2. En el `<head>`: enlaces a `fuentes.css`, `comun.css` y su CSS propio.
3. `<?php include 'includes/header.php'; ?>` justo después de `<body>`.
4. El contenido de la página dentro de `<main>`.
5. `<?php include 'includes/footer.php'; ?>` al final.

## Formularios (registro e inicio de sesión)

Deben usar `method="POST"` y estos nombres de campo:

- Registro: `nombre`, `email`, `password` (y `password2` si hay confirmación).
- Inicio de sesión: `email`, `password`.

Solo hace falta el HTML y el CSS del formulario. La lógica en PHP la añade quien lleve el backend.
