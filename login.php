<?php
session_name("Login");
session_start();

    // Validar usuario y contraseña
if ($_POST['usuario'] === 'Carlos' && $_POST['clave'] === '134') {
    // Establecer variables de sesión
    $_SESSION['Nombre'] = "Carlos";
    $_SESSION['Apellido'] = "Alfaro";
    $_SESSION['Pais'] = "El Salvador";

    echo "Sesión Iniciada correctamente. <br>";
    echo "Bienvenido, " . $_SESSION['Nombre'] . " " . $_SESSION['Apellido'] . " de " . $_SESSION['Pais'];
} else {
    // Credenciales incorrectas
    echo "Datos incorrectos. <a href='index.php'>Volver</a>";
}
