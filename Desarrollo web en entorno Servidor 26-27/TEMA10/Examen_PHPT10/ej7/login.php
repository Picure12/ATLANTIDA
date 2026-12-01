<?php
session_start();

$usuario = $_POST['usuario'] ?? '';
$clave = $_POST['clave'] ?? '';

if ($usuario === "ana" && $clave === "1234") {

    session_regenerate_id(true);

    $_SESSION['usuario_id'] = 1;
    $_SESSION['nombre'] = "Ana";

    header("Location: panel.php");
    exit();

} else {

    header("Location: login.php?error=1");
    exit();

}
?>