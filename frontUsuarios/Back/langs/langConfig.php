<?php
session_start();

// Definir los idiomas permitidos
$idiomas_permitidos = array('es', 'en');

// Determinar el idioma seleccionado o por defecto
// Si se ha seleccionado un idioma a través de la URL, lo guardamos en la sesión
if (isset($_GET['lang']) && in_array($_GET['lang'], $idiomas_permitidos)) {
    $_SESSION['lang'] = $_GET['lang']; // Guardamos el idioma seleccionado en la sesión
} elseif (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'es'; // Idioma por defecto
}

// Cargar el archivo de idioma correspondiente
$lang_file = $_SESSION['lang'] . '.php';
if (file_exists("../../Back/langs/" . $lang_file)) {
    include("../../Back/langs/" . $lang_file); // Incluimos el archivo de idioma
} else {
    echo "Error: Archivo de idioma no encontrado.";
    exit;
}

// Función para obtener la cadena traducida
function traducir($clave)
{
    global $lang; // Aseguramos que la variable $lang esté disponible
    return isset($lang[$clave]) ? $lang[$clave] : $clave; // Retorna la clave si no se encuentra la traducción
}
?>