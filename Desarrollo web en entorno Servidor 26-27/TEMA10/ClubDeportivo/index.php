<?php
require 'php/conexion.php';
require 'php/funciones.php';
require 'php/sesion.php';
$seccion = $_GET['seccion'] ?? 'inicio';
if (!is_string($seccion) || !isset(menu()[$seccion])) {
    http_response_code(403);
    $seccion = 'inicio';
}
if ($seccion === 'salir') {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time()-3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
    header('Location: index.php'); exit;
}
if ($seccion === 'acceder' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = filas('SELECT Id,Nombre,password FROM socio WHERE usuario=?','s',$_POST['usuario'] ?? '')[0] ?? null;
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        $_SESSION = ['id'=>(int)$u['Id'],'nombre'=>$u['Nombre']];
        header('Location: index.php'); exit;
    }
    $error = 'Usuario o contraseña incorrectos';
}
// Comprobar el permiso también al recibir formularios.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !admin() && !in_array($seccion, ['acceder','mis_datos','testimonios','productos'])) {
    http_response_code(403); exit('Acceso no permitido');
}
cabecera();
try { require 'php/'.$seccion.'.php'; }
catch (Throwable $e) { echo '<p class="error">No se pudo completar la operación.</p>'; }
pie();
