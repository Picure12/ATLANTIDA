<?php
session_start();
require_once 'conexion.php';
if (isset($_SESSION['usuario_id'])) {
    $consulta = $conexion->prepare('SELECT id, login, nombre, tipo FROM usuarios WHERE id = ?');
    $consulta->bind_param('i', $_SESSION['usuario_id']);
    $consulta->execute();
    $usuario = $consulta->get_result()->fetch_assoc();
    if ($usuario) {
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['tipo'] = $usuario['tipo'];
    } else {
        $_SESSION = [];
    }
}
