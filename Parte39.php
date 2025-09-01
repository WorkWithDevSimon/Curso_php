<!-- 🐘 CURSO de PHP desde CERO - Como OBTENER la FECHA ACTUAL en ESPAÑOL en PHP [FUNCION PROPIA]
 -->

 <?php

date_default_timezone_set("America/Chile");

// Creamos una función para obtener la fecha en español
function fecha_espanol_larga() {
    $fecha_dia = date("d");
    $fecha_mes = date("m");
    $fecha_year = date("Y");

    $dia_semana = [
        "Monday" => "Lunes",
        "Tuesday" => "Martes",
        "Wednesday" => "Miércoles",
        "Thursday" => "Jueves",
        "Friday" => "Viernes",
        "Saturday" => "Sábado",
        "Sunday" => "Domingo"
    ];

    $mes_year = [
        "01" => "Enero",
        "02" => "Febrero",
        "03" => "Marzo",
        "04" => "Abril",
        "05" => "Mayo",
        "06" => "Junio",
        "07" => "Julio",
        "08" => "Agosto",
        "09" => "Septiembre",
        "10" => "Octubre",
        "11" => "Noviembre",
        "12" => "Diciembre",
    ];

    // Obtenemos el día de la semana en español
    $dia_actual = date("l"); // Día de la semana en inglés
    $dia_semana_espanol = $dia_semana[$dia_actual];

    // Obtenemos el mes en español
    $mes_actual = $mes_year[$fecha_mes];

    // Formamos la fecha final
    $fecha_final = $dia_semana_espanol . " " . $fecha_dia . " de " . $mes_actual . " de " . $fecha_year;

    return $fecha_final;
}

// Llamamos a la función y mostramos la fecha
 
echo fecha_espanol_larga();
?>
