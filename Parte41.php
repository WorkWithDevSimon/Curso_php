<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<!-- 🐘 CURSO de PHP desde CERO - ENVIAR FORMULARIOS con METODO GET & POST en PHP (DIFERENCIAS)
 -->



    <!-- el action es basimanete a que archivo
     queremos enviar dicha informacion del formulario
     Despues biene em metodo puede ser POST O GET
     
     -El método POST sirve para enviar datos desde una página web a un servidor, como cuando llenas un formulario y envías información. Es útil para guardar o actualizar datos, como un comentario o una compra.

     El método GET se usa para pedir información al servidor, como cuando buscas algo en una página web. Los datos se envían en la URL, por ejemplo, al hacer clic en un enlace o realizar una búsqueda.
     -->
     <!-- Ojo anda a ver indexphpPart41 que eesta toda la informacion -->

    <form action="indexphpPart41.php" method="GET">
        <div>
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" >
        </div>
        <br>
        <label for="asignatura">Asignatura</label>
        <select name="asignatura" id="asignatura">
            <option value="Ingles">Ingles</option>
            <option value="Matematica">Matematica</option>
            <option value="Ciencias">Ciencias</option>
            <option value="Lenguaje">Lenguaje</option>
        </select>
        <br>
        <br>
        <label for="opcion-1">
            <input type="checkbox" value="Manzana"
            id="opcion-1" name="frutas"> 
            Manzana
        </label>
        <br>
        <br>
        <br>
        <button  type="submit">Enviar</button>
    </form>
</body>
</html>