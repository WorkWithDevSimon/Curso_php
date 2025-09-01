<!-- 🐘 CURSO de PHP desde CERO - EJEMPLO de MANEJO de COOKIES en PHP (CREAR & ELIMINAR) -->

<?php

// setcookie("Nombre",valor,expiracion,dir,dominio,secure,jttponly)

// Explicación breve:
// Nombre: El nombre de la cookie (clave).
// Valor: El valor que guarda (como texto).
// Expiración: Fecha y hora en que expira (en segundos, usando time()).

// Ruta: Directorio donde es válida (e.g., / para todo el sitio).
// /: Disponible en todo el sitio.
// /ruta/específica/: Disponible solo en esa parte del sitio.


// Dominio: El dominio donde funciona (e.g., example.com).
// Secure: Solo se envía por HTTPS (true/false).
// HttpOnly: Solo accesible por HTTP, no por JavaScript (mejora seguridad).
//Ejemplo:
setcookie("usuario", "Simón", time() + 3600, "/", "example.com", true, true);
// // Crea una cookie llamada usuario.
// Contiene el valor Simón.
// Expira en 1 hora (3600 segundos).
// Funciona en todo el sitio (/).
// Solo se envía por HTTPS.
// No puede ser leída por JavaScript (HttpOnly).

// AHORA VAMOS A ELIMINAR UN COOKIE
// setcookie("usuario", "", time() - 3600, "/");
// Nombre: "usuario" → La cookie que quieres eliminar.
// Valor: "" → Dejar vacío.
// Expiración: time() - 3600 → Fecha en el pasado.
// Ruta: "/" → El mismo alcance que tenía al crearla.


// No necesitas esperar 3600 segundos para eliminar la cookie. Al usar time() - 3600, le estás diciendo al navegador que la cookie ya está expirada, porque su tiempo de expiración es en el pasado. Esto hace que el navegador la elimine de inmediato al recibir esa instrucción.


?>











<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>