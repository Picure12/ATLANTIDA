<h2>Socios</h2>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $nombre = trim($_POST['Nombre']);
    $edad = (int) $_POST['Edad'];
    $usuario = $_POST['usuario'];
    $telefono = $_POST['Teléfono'];
    $anterior = $id ? filas('SELECT * FROM socio WHERE Id=?', 'i', $id)[0] : null;
    $imagen = foto('Foto', $anterior['Foto'] ?? 'imagenes/club.svg');
    $password = $_POST['password'] !== '' ? password_hash($_POST['password'], PASSWORD_DEFAULT) : ($anterior['password'] ?? '');
    if ($password === '')
        throw new Exception('Introduce una contraseña');
    if ($id)
        consulta('UPDATE socio SET Nombre=?,Edad=?,usuario=?,password=?,`Teléfono`=?,Foto=? WHERE Id=?', 'sissssi', $nombre, $edad, $usuario, $password, $telefono, $imagen, $id);
    else
        consulta('INSERT INTO socio (Nombre,Edad,usuario,password,`Teléfono`,Foto) VALUES (?,?,?,?,?,?)', 'sissss', $nombre, $edad, $usuario, $password, $telefono, $imagen);
    echo '<p>Socio guardado.</p>';
}
$editar = (int) ($_GET['editar'] ?? 0);
$s = $editar ? (filas('SELECT * FROM socio WHERE Id=?', 'i', $editar)[0] ?? []) : [];
?>
<form method="get"><input type="hidden" name="seccion" value="socios"><input name="buscar"
        placeholder="Nombre o teléfono" value="<?= h($_GET['buscar'] ?? '') ?>"><button>Buscar</button></form>
<table>
    <tr>
        <th>Foto</th>
        <th>ID</th>
        <th>Nombre</th>
        <th>Edad</th>
        <th>Usuario</th>
        <th>Teléfono</th>
        <th></th>
    </tr>
    <?php $b = '%' . ($_GET['buscar'] ?? '') . '%';
    foreach (filas('SELECT Id,Nombre,Edad,usuario,`Teléfono`,Foto FROM socio WHERE Nombre LIKE ? OR `Teléfono` LIKE ? ORDER BY Nombre', 'ss', $b, $b) as $f) { ?>
        <tr>
            <td><img class="mini" src="<?= h($f['Foto']) ?>" alt="Socio"></td>
            <td><?= h($f['Id']) ?></td>
            <td><?= h($f['Nombre']) ?></td>
            <td><?= h($f['Edad']) ?></td>
            <td><?= h($f['usuario']) ?></td>
            <td><?= h($f['Teléfono']) ?></td>
            <td><a href="?seccion=socios&editar=<?= $f['Id'] ?>">Editar</a></td>
        </tr><?php } ?>
</table>
<h3><?= $editar ? 'Modificar socio' : 'Nuevo socio' ?></h3>
<form method="post" enctype="multipart/form-data" action="?seccion=socios"><input type="hidden" name="id"
        value="<?= $editar ?>">
    <?php campo('Nombre', $s['Nombre'] ?? '');
    campo('Edad', $s['Edad'] ?? '', 'number');
    campo('usuario', $s['usuario'] ?? '');
    campo('Teléfono', $s['Teléfono'] ?? '', 'tel'); ?>
    <label>Contraseña<input type="password" name="password" <?= $editar ? '' : 'required' ?>></label><label>Foto<input
            type="file" name="Foto" accept="image/*"></label><button>Guardar</button>
</form>