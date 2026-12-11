<?php if (!function_exists('menu')) { http_response_code(403); exit; } ?>
<h2>Servicios</h2>
<?php
if (admin() && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id'];
    $d = $_POST['Descripción'];
    $dur = (int) $_POST['Duración'];
    $p = (float) $_POST['Precio'];
    if ($id)
        consulta('UPDATE servicio SET `Descripción`=?,`Duración`=?,Precio=? WHERE Id=?', 'sidi', $d, $dur, $p, $id);
    else
        consulta('INSERT INTO servicio (`Descripción`,`Duración`,Precio) VALUES (?,?,?)', 'sid', $d, $dur, $p);
    echo '<p>Servicio guardado.</p>';
}
$id = admin() ? (int) ($_GET['editar'] ?? 0) : 0;
$s = $id ? (filas('SELECT * FROM servicio WHERE Id=?', 'i', $id)[0] ?? []) : [];
?>
<?php if (admin()) { ?><form method="get"><input type="hidden" name="seccion" value="servicios"><input name="buscar"
        placeholder="Nombre del servicio"><button>Buscar</button></form><?php } ?>
<table>
    <tr>
        <th>Servicio</th>
        <th>Duración (min)</th>
        <th>Precio</th>
        <th></th>
    </tr>
    <?php foreach (filas('SELECT * FROM servicio WHERE `Descripción` LIKE ? ORDER BY `Descripción`', 's', '%' . (admin() ? ($_GET['buscar'] ?? '') : '') . '%') as $f) { ?>
        <tr>
            <td><?= h($f['Descripción']) ?></td>
            <td><?= h($f['Duración']) ?></td>
            <td><?= h($f['Precio']) ?> €</td>
            <td><?php if (admin()) { ?><a href="?seccion=servicios&editar=<?= $f['Id'] ?>">Editar</a><?php } ?></td>
        </tr><?php } ?>
</table>
<?php if (admin()) { ?><h3><?= $id ? 'Modificar servicio' : 'Nuevo servicio' ?></h3>
<form method="post" action="?seccion=servicios"><input type="hidden" name="id"
        value="<?= $id ?>"><?php campo('Descripción', $s['Descripción'] ?? '');
        campo('Duración', $s['Duración'] ?? '', 'number'); ?><label>Precio<input
            type="number" step="0.01" min="0" name="Precio" value="<?= h($s['Precio'] ?? '') ?>"
            required></label><button>Guardar</button></form><?php } ?>