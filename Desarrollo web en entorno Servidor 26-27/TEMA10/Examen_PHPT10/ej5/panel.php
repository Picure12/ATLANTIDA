<?php
session_start();

$_SESSION['nombre'] = 'Desconocido';
$_SESSION['rol'] = 'Desconocido';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p> Nombre: <?= htmlspecialchars($nombre,ENT_QUEOTES, 'UTF-8'); ?> </p>
    <p> Rol: <?= htmlspecialchars($rol,ENT_QUEOTES, 'UTF-8'); ?> </p>      
</body>
</html>