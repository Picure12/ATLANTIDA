<?php
require 'php/conexion.php';
require 'php/funciones.php';
$seccion = $_GET['seccion'] ?? 'inicio';
if (!in_array($seccion, ['inicio', 'socios', 'servicios', 'testimonios', 'noticias', 'citas']))
    $seccion = 'inicio';
cabecera();
try {
    require 'php/' . $seccion . '.php';
} catch (Throwable $e) {
    echo '<p class="error">' . h($e->getMessage()) . '</p>';
}
pie();
