<?php
session_start();
require_once 'conexion.php';
$login = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$origen = $_POST['origen'] ?? 'index.php';
if (!in_array($origen, ['index.php','nosotros.php','servicios.php','contacto.php','usuarios.php'], true)) {
    $origen = 'index.php';
}
$consulta = $conexion->prepare('SELECT * FROM usuarios WHERE login = ?');
$consulta->bind_param('s', $login);
$consulta->execute();
$usuario = $consulta->get_result()->fetch_assoc();
if ($usuario && password_verify($password, $usuario['password'])) {
    session_regenerate_id(true);
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['nombre'] = $usuario['nombre'];
    $_SESSION['tipo'] = $usuario['tipo'];
    header('Location: '.$origen);
} else {
    header('Location: '.$origen.'?error=1');
}
exit();
