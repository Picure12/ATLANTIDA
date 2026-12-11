<?php
require_once 'sesion.php';
$mensaje = '';
$tipo = $_SESSION['tipo'] ?? '';
if (!isset($_SESSION['token'])) $_SESSION['token'] = bin2hex(random_bytes(16));
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['token'], $_POST['token'] ?? '')) exit('Petición no válida');
    if ($tipo === 'admin') {
        $id = (int)($_POST['borrar'] ?? 0);
        $consulta = $conexion->prepare("DELETE FROM usuarios WHERE id = ? AND tipo != 'admin'");
        $consulta->bind_param('i', $id);
        $consulta->execute();
        $mensaje = 'Operación realizada';
    } else {
        $login = trim($_POST['login'] ?? '');
        $nombre = trim($_POST['nombre'] ?? '');
        $password = $_POST['password'] ?? '';
        $id = $_SESSION['usuario_id'] ?? 0;
        $consulta = $conexion->prepare('SELECT id FROM usuarios WHERE login = ? AND id != ?');
        $consulta->bind_param('si', $login, $id);
        $consulta->execute();
        if ($login === '' || $nombre === '') {
            $mensaje = 'Rellena los datos';
        } elseif ($consulta->get_result()->num_rows > 0) {
            $mensaje = 'El login ya existe';
        } elseif (!$id) {
            $nuevoTipo = $_POST['tipo'] ?? '';
            if (!in_array($nuevoTipo, ['normal','socio'], true) || $password === '') {
                $mensaje = 'Datos incorrectos';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $consulta = $conexion->prepare('INSERT INTO usuarios (login,nombre,password,tipo) VALUES (?,?,?,?)');
                $consulta->bind_param('ssss', $login,$nombre,$hash,$nuevoTipo);
                $consulta->execute();
                $mensaje = 'Usuario registrado. Ya puedes iniciar sesión';
            }
        } else {
            if ($password !== '') {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $consulta = $conexion->prepare('UPDATE usuarios SET login=?, nombre=?, password=? WHERE id=?');
                $consulta->bind_param('sssi', $login,$nombre,$hash,$id);
            } else {
                $consulta = $conexion->prepare('UPDATE usuarios SET login=?, nombre=? WHERE id=?');
                $consulta->bind_param('ssi', $login,$nombre,$id);
            }
            $consulta->execute();
            $_SESSION['nombre'] = $nombre;
            $usuario['nombre'] = $nombre;
            $usuario['login'] = $login;
            $mensaje = 'Datos actualizados';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Usuarios</title><link rel="stylesheet" href="estilos.css"></head>
<body>
<?php require_once 'header.php'; ?>
<main>
<h2>Usuarios</h2>
<p><?= htmlspecialchars($mensaje) ?></p>
<?php if ($tipo === 'admin'): ?>
<table border="1" cellpadding="8">
<tr><th>Id</th><th>Login</th><th>Nombre</th><th>Tipo</th><th>Acción</th></tr>
<?php
$consulta = $conexion->prepare('SELECT id, login, nombre, tipo FROM usuarios ORDER BY id');
$consulta->execute();
$lista = $consulta->get_result();
while ($fila = $lista->fetch_assoc()): ?>
<tr>
<td><?= $fila['id'] ?></td><td><?= htmlspecialchars($fila['login']) ?></td><td><?= htmlspecialchars($fila['nombre']) ?></td><td><?= htmlspecialchars($fila['tipo']) ?></td>
<td><?php if ($fila['tipo'] !== 'admin'): ?>
<form method="POST"><input type="hidden" name="token" value="<?= $_SESSION['token'] ?>"><button name="borrar" value="<?= $fila['id'] ?>">Borrar</button></form>
<?php endif; ?></td></tr>
<?php endwhile; ?>
</table>
<?php else: ?>
<h3><?= $tipo ? 'Modificar mis datos' : 'Registro de usuario' ?></h3>
<form method="POST">
<input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
<label>Login:</label><input name="login" required maxlength="60" value="<?= htmlspecialchars($usuario['login'] ?? '') ?>"><br><br>
<label>Nombre completo:</label><input name="nombre" required maxlength="120" value="<?= htmlspecialchars($usuario['nombre'] ?? '') ?>"><br><br>
<label>Contraseña:</label><input type="password" name="password" <?= $tipo ? '' : 'required' ?>><br><br>
<?php if (!$tipo): ?>
<label>Tipo:</label><select name="tipo"><option value="normal">Normal</option><option value="socio">Socio</option></select><br><br>
<?php else: ?>
<p>Tipo: <?= htmlspecialchars($tipo) ?></p><p>Deja la contraseña vacía si no quieres cambiarla.</p>
<?php endif; ?>
<button type="submit">Guardar</button>
</form>
<?php endif; ?>
</main><footer><?php require 'footer.php'; ?></footer>
</body></html>
