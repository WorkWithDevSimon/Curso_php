

<!-- 🐘 CURSO de PHP desde CERO - 44 SELECT y CHECKBOX multiples en FORMULARIOS PHP
 -->

 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
 </head>
 <body>
    <!-- Ahoa si dejamas action="" vacio signfica que la informacion se ira al mismo archvio
     donde esta el formulario es decir aqui -->
 <form action="indexphpPart42.php" method="POST">
        
        <label for="asignatura">Asignatura</label>
        <!-- primer es poner multiple -->
        <!-- y en el name le ponemos unos corchetes
         como un arreglo [] -->
         <!--  -->
        <select name="asignatura[]" id="asignatura" multiple>
            <option value="Ingles">Ingles</option>
            <option value="Matematica">Matematica</option>
            <option value="Ciencias">Ciencias</option>
            <option value="Lenguaje">Lenguaje</option>
        </select>
        <br>
        <br>
        <!-- Exactamente, el atributo for en el <label> hace referencia al id del <input>. Esto establece una relación entre ambos elementos, de modo que al hacer clic en el texto del <label>, se activa el <input> correspondiente. Es una forma de mejorar la usabilidad y accesibilidad del formulario. -->
         <!-- El corchete [] en name="frutas[]" tiene un propósito muy importante. En este caso, indica que el campo de formulario frutas puede contener múltiples valores, y PHP lo interpretará como un array (arreglo) cuando el formulario sea enviado. -->

         <!-- El name="frutas[]" significa que si este checkbox es seleccionado, el valor de "Manzana" se agregará al arreglo frutas[] en lugar de ser solo un valor individual.

            Si tienes varios checkboxes con el mismo name="frutas[]", los valores seleccionados se enviarán como un arreglo. Por ejemplo, si el usuario selecciona los checkboxes "Manzana" y "Pera", el valor enviado sería algo así como frutas[] = Manzana y frutas[] = Pera. -->
            <!-- Si el usuario selecciona "Manzana" y "Pera", el arreglo enviado a PHP será:
             
            $_POST['frutas'] = ['Manzana', 'Pera']; -->
        <label for="opcion-1">
            <input type="checkbox" value="Manzana"
            id="opcion-1" name="frutas[]"> 
            Manzana
        </label>        
        <label for="opcion-2">
            <input type="checkbox" value="Fresa"
            id="opcion-1" name="frutas[]"> 
            Fresa
        </label>        
        <label for="opcion-3">
            <input type="checkbox" value="Uva"
            id="opcion-1" name="frutas[]"> 
            Uva
        </label>
        <br>
        <br>
        <br>
        <button  type="submit">Enviar</button>
    </form>
    
 </body>
 </html>