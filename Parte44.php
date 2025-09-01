<!-- Sessiones en PHP -->


<!-- Las sessiones en aplicaciones web desarolladas
 con php nos sirven para almacenar informacion durante
 toda la visita de un usuario a un sitio web. Dicha informacion
 se almacena en el servidor.-->


 <!-- Ejemplo de uso sesiones:Inciio de session(login)
  Buscadores(que recuerde termino de busqueda) etc. -->
  <?php
// Si necesitas personalizar el nombre de la sesión, usas session_name().
// session_start() es esencial para iniciar la sesión y es necesario en todos los scripts que trabajen con sesiones.
session_name("Login");
session_start();

 

// isset() verifica si una variable está definida y no es null.
//Ojo eliminar_sesion es basicamente el name del formulario.

if (isset($_POST['eliminar_sesion'])) {
    session_unset(); // Elimina todas las variables de sesión
    session_destroy(); // Destruye la sesión
    header("Location: index.php"); // Redirige para refrescar la página
    exit();
}


?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session</title>
</head>
<body>
    <form action="login.php" method="POST">
        <label for="usuario">Usuario:</label>
        <input type="text" id="usuario" name="usuario" required><br><br>

        <label for="contraseña">Contraseña:</label>
        <input type="password" id="contraseña" name="clave" required><br><br>

        <button type="submit">Enviar</button>
    </form>
    <form action="" method="POST">
    <button type="submit" name="eliminar_sesion">Eliminar sesión</button>
    </form>

</body>
</html>
