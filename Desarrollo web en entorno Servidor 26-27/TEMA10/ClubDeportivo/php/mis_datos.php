<?php if (!function_exists('menu')) { http_response_code(403); exit; } ?>
<h2>Mis datos personales</h2>
<?php
$id = $_SESSION['id'];
$s = filas('SELECT * FROM socio WHERE Id=?','i',$id)[0];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $clave = $_POST['password'] ?? '';
    $password = $clave !== '' ? password_hash($clave,PASSWORD_DEFAULT) : $s['password'];
    consulta('UPDATE socio SET `Teléfono`=?,Foto=?,password=? WHERE Id=?','sssi',$_POST['Teléfono'],foto('Foto',$s['Foto']),$password,$id);
    $s = filas('SELECT * FROM socio WHERE Id=?','i',$id)[0];
    echo '<p>Datos guardados.</p>';
}
?>
<img class="mini" src="<?= h($s['Foto']) ?>" alt="Foto">
<p>Nombre: <?= h($s['Nombre']) ?></p>
<p>DNI: <?= h($s['DNI']) ?></p>
<p>Edad: <?= h($s['Edad']) ?></p>
<p>Usuario: <?= h($s['usuario']) ?></p>
<form method="post" enctype="multipart/form-data">
    <?php campo('Teléfono',$s['Teléfono'],'tel'); ?>
    <label>Nueva contraseña (opcional)<input type="password" name="password"></label>
    <label>Foto<input type="file" name="Foto" accept="image/*"></label>
    <button>Guardar</button>
</form>
