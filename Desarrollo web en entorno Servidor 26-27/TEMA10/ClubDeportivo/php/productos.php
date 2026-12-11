<?php if (!function_exists('menu')) { http_response_code(403); exit; } ?>
<h2>Productos</h2>
<?php
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $id=(int)($_POST['id'] ?? 0);
    if (admin()) {
        if (isset($_POST['borrar'])) consulta('DELETE FROM producto WHERE Id=?','i',$id);
        else {
            $nombre=trim($_POST['Nombre']); $precio=(float)$_POST['Precio'];
            if ($nombre==='' || $precio<0) throw new Exception('Datos incorrectos');
            if ($id) consulta('UPDATE producto SET Nombre=?,Precio=? WHERE Id=?','sdi',$nombre,$precio,$id);
            else consulta('INSERT INTO producto (Nombre,Precio) VALUES (?,?)','sd',$nombre,$precio);
        }
    } else {
        if (isset($_POST['quitar'])) unset($_SESSION['cesta'][$id]);
        elseif (filas('SELECT Id FROM producto WHERE Id=?','i',$id)) $_SESSION['cesta'][$id]=($_SESSION['cesta'][$id] ?? 0)+1;
    }
}
$productos=filas('SELECT * FROM producto WHERE Nombre LIKE ? ORDER BY Nombre','s','%'.($_GET['buscar'] ?? '').'%');
?>
<form method="get"><input type="hidden" name="seccion" value="productos"><input name="buscar" placeholder="Buscar producto"><button>Buscar</button></form>
<table><tr><th>Producto</th><th>Precio</th><th>Acción</th></tr>
<?php foreach ($productos as $p) { ?>
<tr><td><?= h($p['Nombre']) ?></td><td><?= h($p['Precio']) ?> €</td><td>
<form method="post"><input type="hidden" name="id" value="<?= $p['Id'] ?>">
<?php if (admin()) { ?><a href="?seccion=productos&editar=<?= $p['Id'] ?>">Editar</a> <button name="borrar">Eliminar</button><?php } else { ?><button name="anadir">Añadir a cesta</button><?php } ?>
</form></td></tr><?php } ?></table>
<?php if (admin()) { $id=(int)($_GET['editar'] ?? 0); $p=filas('SELECT * FROM producto WHERE Id=?','i',$id)[0] ?? []; ?>
<h3>Guardar producto</h3><form method="post" action="?seccion=productos"><input type="hidden" name="id" value="<?= $id ?>"><?php campo('Nombre',$p['Nombre'] ?? ''); ?><label>Precio<input type="number" min="0" step="0.01" name="Precio" value="<?= h($p['Precio'] ?? '') ?>" required></label><button>Guardar</button></form>
<?php } else { ?>
<h3>Mi cesta</h3>
<?php $total=0; foreach ($_SESSION['cesta'] ?? [] as $id=>$cantidad) { $p=filas('SELECT * FROM producto WHERE Id=?','i',$id)[0] ?? null; if (!$p) continue; $total+=$p['Precio']*$cantidad; ?>
<form method="post"><?= h($p['Nombre']) ?> x <?= $cantidad ?><input type="hidden" name="id" value="<?= $id ?>"><button name="quitar">Quitar</button></form>
<?php } ?><p>Total: <?= number_format($total,2) ?> €</p><?php } ?>
