<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Actividad 02 - Suite de Herramientas PHP</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php 
// --- Función para ver si algo es palíndromo ---
// Básicamente limpian el texto, quitan espacios, tildes y símbolos raros
// y luego comparan el texto normal con su versión al revés.
function es_palindromo($texto){
    $texto_limpio = $texto;
    $texto_limpio = strtolower(str_replace(" ", "", $texto_limpio)); 
    $texto_limpio = iconv('UTF-8', 'ASCII//TRANSLIT', $texto_limpio); 
    $texto_limpio = preg_replace('/[^a-z0-9]/', '', $texto_limpio); 

    if ($texto_limpio === strrev($texto_limpio)){
        $mensaje = " es palíndromo";
    } else {
        $mensaje = " no es palíndromo";
    }
    return $mensaje;
}
?>

<!-- === Palíndromos === -->
<section class="seccion">
<h1>Evaluador de palíndromos</h1>

<form action="index.php" method="post">
    <input type="text" name="palindromo" placeholder="Introduzca el texto (ej: Anita lava la tina)">
    <input type="submit" value="Verificar">
</form>

<?php
// Si se mandó algo, lo procesamos. Si no, mostramos un mensajito.
if (isset($_POST["palindromo"])){
    $resultado = es_palindromo($_POST["palindromo"]);
    $texto = $_POST["palindromo"];
    echo "<div class='resultado'>{$texto}{$resultado}</div>";
} else {
    echo "<div class='mensaje'>Por favor introduzca un texto</div>";
}
?>
</section>

<!-- === Menú del día === -->
<section class="seccion">
<h1>Menú del día</h1>

<?php 
// Menú semanal (cada día tiene 3 platos)
$menu_semanal = [
    'lunes' => ['Ensalada verde', 'Sopa de lentejas', 'Pasta con pesto'],
    'martes' => ['Crema de zanahoria', 'Hamburguesa de garbanzos', 'Arroz con verduras'],
    'miercoles' => ['Gazpacho', 'Lasagna vegetariana', 'Ensalada de quinoa'],
    'jueves' => ['Puré de calabacín', 'Falafel con hummus', 'Pizza vegetariana'],
    'viernes' => ['Sopa de tomate', 'Burrito de frijoles', 'Pasta primavera'],
    'sabado' => ['Ensalada César vegana', 'Curry de verduras', 'Wok de tofu'],
    'domingo' => ['Guiso de lentejas', 'Empanadas vegetales', 'Risotto de champiñones']
];

// Funciones para limpiar y validar el día que mete el usuario
function limpiar_entrada($texto) {
    $limpio = strtolower(str_replace(" ", "", $texto));
    $limpio = iconv('UTF-8', 'ASCII//TRANSLIT', $limpio);
    return preg_replace('/[^a-z]/', '', $limpio);
}

function validar_dia_semana($dia) {
    $dias_validos = ["lunes", "martes", "miercoles", "jueves", "viernes", "sabado", "domingo"];
    return in_array($dia, $dias_validos);
}

function entrada_valida($entrada){
    $entrada_valida = limpiar_entrada($entrada);
    if (validar_dia_semana($entrada_valida)){
        return $entrada_valida;
    } else {
        return false;
    }
}
?>

<form action="index.php" method="post">
    <input type="text" name="elegir_dia" placeholder="Ingrese un día de la semana">
    <input type="submit" value="Consultar menú">
</form>

<?php
// Si el usuario escribió algo, revisamos si es un día válido
if (isset($_POST["elegir_dia"])){
    $dia_limpio = entrada_valida($_POST["elegir_dia"]);
    if ($dia_limpio !== false) {
        echo "<h2>Menú del " . ucfirst($dia_limpio) . "</h2>";
        echo "<ul class='menu-lista'>";
        foreach($menu_semanal[$dia_limpio] as $plato) {
            echo "<li>$plato</li>";
        }
        echo "</ul>";
    } else {
        echo "<div class='error'>" . $_POST["elegir_dia"] . " no es un día válido</div>";
    }
}
?>
</section>

<!-- === Calculadora básica === -->
<section class="seccion">
<h1>Calculadora</h1>

<form action="resultado.php" method="post">
    <div class="inputs-y-operaciones">
    <div class="inputs-calculadora">
        <input type="text" name="num_1" placeholder="Primer número">
        <input type="text" name="num_2" placeholder="Segundo número">
    </div>

    <div class="operaciones">
        <label><input type="radio" name="operacion" value="suma"> Sumar</label>
        <label><input type="radio" name="operacion" value="resta"> Restar</label>
        <label><input type="radio" name="operacion" value="multiplicacion"> Multiplicar</label>
        <label><input type="radio" name="operacion" value="division"> Dividir</label>
        </div>
    </div>
    <input type="submit" name="Calcular" value="Calcular">
</form>
</section>

<!-- === Simulador de luces === -->
<section class="seccion">
<h1>Simulador de Luces</h1>

<?php
// 8 luces, todas apagadas al principio
$luces = [false, false, false, false, false, false, false, false];

if (isset($_POST['secuencia'])) {
    $secuencia = $_POST['secuencia'];
    $interruptores = explode(",", $secuencia);

    // Vamos encendiendo/apagando según los números que meta el usuario
    foreach ($interruptores as $interruptor) {
    $indice = intval(trim($interruptor));
    if ($indice >= 0 && $indice <= 7) {
        $luces[$indice] = !$luces[$indice];
    }
}

    // Mostramos cómo quedaron las luces
    $estado_final = [];
    foreach ($luces as $luz) {
        $estado_final[] = $luz ? "true" : "false";
    }

    echo "<div class='resultado-luces'>";
    echo "<h3>Estado final de las luces:</h3>";
    echo "<p>" . implode(", ", $estado_final) . "</p>";
    echo "</div>";
}
?>

<form action="index.php" method="post">
    <input type="text" name="secuencia" placeholder="Ej: 1,2,3,4,4,4,4,3,5">
    <input type="submit" value="Aplicar secuencia">
</form>
</section>

<!-- === Cálculo de letra del DNI === -->
<section class="seccion">
<h1>Calculador de Letra para DNI</h1>

<?php
// Calcula la letra a partir del número del DNI
function calcular_letra($numero){
    $equivalencias = [
    0=>"T",1=>"R",2=>"W",3=>"A",4=>"G",5=>"M",6=>"Y",7=>"F",8=>"P",9=>"D",
    10=>"X",11=>"B",12=>"N",13=>"J",14=>"Z",15=>"S",16=>"Q",17=>"V",18=>"H",19=>"L",
    20=>"C",21=>"K",22=>"E"
    ];
    $num_dni = $numero % 23;
    $letra = $equivalencias[$num_dni];
    echo "<div class='resultado-dni'>Su DNI $numero$letra tiene la letra: $letra</div>";
}

// Validar que el DNI sea solo números y tenga máximo 8 dígitos
function validar_dni($dni) {
    $dni = str_replace([" ", ".", ","], "", $dni);
    $dni = preg_replace('/[^0-9]/', '', $dni);
    return ctype_digit($dni) && strlen($dni) <= 8;
}
?>

<form action="index.php" method="post">
    <input type="text" name="num_dni" placeholder="Ej: 12345678 (sin letra)">
    <input type="submit" value="Calcular letra">
</form>

<?php
if (isset($_POST['num_dni'])){
    $dni = $_POST['num_dni'];
    if (validar_dni($dni)) {
        calcular_letra($dni);
    } else {
        echo "<div class='error'>DNI no válido. Use solo números (máx. 8 dígitos)</div>";
    }
}
?>
</section>

</body>
</html>



