<?php
// Función para SUMAR dos números
function sumar($num_1,$num_2){
    // Primero convertimos comas a puntos por si el usuario usa decimales con coma
    $operando_1 = str_replace(",", ".", $num_1);
    $operando_2 = str_replace(",", ".", $num_2);

    // Verificamos que ambos sean números válidos
    if(is_numeric($operando_1) && is_numeric($operando_2)){
         // Si son números, los convertimos a float y sumamos
         $resultado = (float)$operando_1 + (float)$operando_2;
        return $resultado; // Devolvemos el resultado
    }else{
        // Si no son números, mostramos error
        echo("<h2> Por favor introduzca solo numeros</h2>");
        return false; // Devolvemos false para indicar error
    }
}

// Función para RESTAR dos números (misma lógica que sumar)
function restar($num_1,$num_2){
    $operando_1 = str_replace(",", ".", $num_1);
    $operando_2 = str_replace(",", ".", $num_2);

    if(is_numeric($operando_1) && is_numeric($operando_2)){
         $resultado = (float)$operando_1 - (float)$operando_2;
        return $resultado;
    }else{
        echo("<h2> Por favor introduzca solo numeros</h2>");
        return false; 
    }
}

// Función para MULTIPLICAR dos números
function multiplicar($num_1,$num_2){
    $operando_1 = str_replace(",", ".", $num_1);
    $operando_2 = str_replace(",", ".", $num_2);

    if(is_numeric($operando_1) && is_numeric($operando_2)){
         $resultado = (float)$operando_1 * (float)$operando_2;
        return $resultado;
    }else{
        echo("<h2> Por favor introduzca solo numeros</h2>");
        return false; 
    }
}

// Función para DIVIDIR dos números (tiene validación extra para división por cero)
function dividir($num_1, $num_2) {
    $operando_1 = str_replace(",", ".", $num_1);
    $operando_2 = str_replace(",", ".", $num_2);

    if (is_numeric($operando_1) && is_numeric($operando_2)) {
        // Verificamos que el divisor no sea cero
        if ((float)$operando_2 != 0) {
            $resultado = (float)$operando_1 / (float)$operando_2;
            return $resultado;
        } else {
            // Mensaje especial para división por cero
            echo "<h2>No se puede dividir entre '0'</h2>";
            return false;
        }
    } else {
        echo "<h2>Por favor introduzca solo números</h2>";
        return false;
    }
}  

// Función para mostrar el mensaje del resultado
function mensaje($resultado, $operacion){
    // La línea de DEBUG está comentada, pero era útil para ver qué estaba pasando
    //echo "DEBUG: resultado=$resultado, tipo=" . gettype($resultado) . "<br>";
    
    // Si el resultado no es false ni null, mostramos el resultado
    if ($resultado !== false && $resultado !== null){
        echo("<h1> El resultado de la " . $operacion . " es: " . $resultado ."</h1>");
    } else {
        // Si hay error, pedimos que lo intente de nuevo
        echo("<h1> Inténtelo de nuevo </h1>");
    }
}

// Aquí empieza el procesamiento del formulario
// Verificamos que se haya enviado la operación y el botón Calcular
if (isset($_POST['operacion']) && isset($_POST['Calcular'])){
    // Usamos un switch para decidir qué operación hacer
    switch ($_POST['operacion']) {
    case 'suma':
        // Llamamos a la función sumar y mostramos el resultado
        $resultado = sumar($_POST['num_1'], $_POST['num_2']);
        mensaje($resultado, "suma");
        break;
    case 'resta':
        $resultado = restar($_POST['num_1'], $_POST['num_2']);
        mensaje($resultado, "resta");
        break;
    case 'multiplicacion':
        $resultado = multiplicar($_POST['num_1'], $_POST['num_2']);
        mensaje($resultado, "multiplicación" );
        break;
    case 'division':
        $resultado = dividir($_POST['num_1'], $_POST['num_2']);
        mensaje($resultado, "división");
        break;
    default:
        // Si la operación no coincide con ningún case
        echo ("<h2>Por favor seleccione una operación</h2>");
        break;
    }
} else {
    // Si no se envió el formulario correctamente
    echo ("<h2>Debe seleccionar operadores y tipo de operación</h2>");
}
?>