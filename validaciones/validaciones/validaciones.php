<?php
$input_texto = "texto select";
$palabras_prohibidas = ['select', 'delete', 'update', 'insert', 'drop', 'union'];
$es_seguro = true;
$palabra_encontrada = null;

$input_lower = strtolower($input_texto);
foreach ($palabras_prohibidas as $palabra) {
    if (strpos($input_lower, $palabra) !== false) {
        $es_seguro = false;
        $palabra_encontrada = $palabra;
        break;
    }
}

if ($es_seguro) {
    $input = filter_var($input_texto, FILTER_SANITIZE_STRING);
    echo "Input seguro'{$input}'\n";
    echo "guardado";
} else {
    echo "Se encontró la palabra clave SQL prohibida: '{$palabra_encontrada}'\n";
}