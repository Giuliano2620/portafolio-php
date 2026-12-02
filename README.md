# Portafolio PHP

Aplicación web hecha con PHP y MySQL para administrar proyectos y las tecnologías que usan.

## Qué incluye

- CRUD completo de proyectos y tecnologías
- Relación entre tablas con clave foránea y JOIN
- Login con sesiones y contraseñas hasheadas (`password_hash`)
- Consultas preparadas con PDO
- Código separado en capas: conexión, funciones, lógica y vistas

## Tecnologías

PHP, MySQL, HTML, CSS (Flexbox)

## Cómo ejecutarlo

1. Instalá XAMPP e iniciá Apache y MySQL.
2. Copiá la carpeta del proyecto dentro de `htdocs`.
3. Ejecutá `database.sql` en phpMyAdmin para crear la base y las tablas.
4. Copiá `config/conexion.example.php` como `config/conexion.php` y ajustá los datos si hace falta.
5. Creá un usuario con un script que use `password_hash` (la tabla `usuarios` empieza vacía).
6. Abrí `http://localhost/` seguido de la carpeta del proyecto.