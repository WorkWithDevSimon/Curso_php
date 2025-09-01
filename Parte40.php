<!-- 🐘 CURSO de PHP desde CERO - Como ENCRIPTAR una CONTRASEÑA o CLAVE en PHP (HASH en PHP)
 -->

 <!-- Un hash es como una "huella digital" de un dato. Por ejemplo, si tienes una contraseña como "12345", en lugar de guardarla directamente (lo cual es inseguro), puedes convertirla en un código único que no se puede revertir al original. Esto lo hace más seguro.

Imagina que escribes una palabra en una caja y la caja la transforma en un código que siempre será igual para esa palabra, pero nadie puede abrir la caja para saber qué escribiste.

En PHP, usamos funciones como password_hash() para crear ese código y password_verify() para comprobarlo.

Ejemplo humano:

Tienes la clave "12345".
PHP la convierte en algo como: $2y$10$Kj5... (un hash).
Cuando ingreses la clave otra vez, PHP no "abre" el hash, sino que verifica si coincide con la huella. -->

<!-- Estas son algunas funciones de hash en php -->
<?php


$clave="HolaMundo123";

echo md5($clave);
// Primer funciin md5 y sha1 pero esta ya no se usan
//porque es muy facil decifrar estas contraseña actualmente.

//otras funcioines que tenemos son estas:
$data = "HolaMundo";
$hash = sha1($data);
echo $hash; // Ejemplo de salida: f0ef7081e1539ac00ef5b761b4fb01b3c29384c6


$password = "12345";
$hash = password_hash($password, PASSWORD_DEFAULT);
echo $hash; // Ejemplo de salida: $2y$10$E1x2F...


// Se usa para verificar si una contraseña coincide con su hash.
 
$password = "12345";
$hash = password_hash($password, PASSWORD_DEFAULT);

if (password_verify($password, $hash)) {
    echo "¡Contraseña correcta!";
} else {
    echo "Contraseña incorrecta.";
}


// 6. password_needs_rehash()
// Comprueba si un hash necesita ser actualizado según un nuevo algoritmo o costo.

 
$hash = password_hash("12345", PASSWORD_DEFAULT);

if (password_needs_rehash($hash, PASSWORD_DEFAULT)) {
    $hash = password_hash("12345", PASSWORD_DEFAULT); // Recalcula el hash
}


// Estas son las funciones principales. Para contraseñas, siempre usa password_hash() y password_verify(), ya que están diseñadas para seguridad moderna.


?>