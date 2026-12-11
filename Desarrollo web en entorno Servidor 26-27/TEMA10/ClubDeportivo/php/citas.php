<?php if (!function_exists('menu')) { http_response_code(403); exit; } ?>
<h2>Citas</h2>
<?php
$hoy = date('Y-m-d');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $socio = (int) $_POST['socio'];
    if ($socio <= 0) throw new Exception('Socio no válido');
    $fecha = $_POST['Fecha'];
    $hora = $_POST['Hora'];
    if (isset($_POST['borrar'])) {
        if ($fecha <= $hoy)
            echo '<p>No se pueden cancelar citas de hoy o anteriores.</p>';
        else {
            consulta('DELETE FROM citas WHERE socio=? AND Fecha=? AND Hora=? AND Fecha>CURDATE()', 'iss', $socio, $fecha, $hora);
            echo '<p>Cita cancelada.</p>';
        }
    } elseif ($fecha < $hoy)
        echo '<p>No se pueden crear citas pasadas.</p>';
    elseif (filas('SELECT socio FROM citas WHERE socio=? AND Fecha=? AND Hora=?', 'iss', $socio, $fecha, $hora))
        echo '<p>El socio ya tiene una cita a esa hora.</p>';
    else {
        consulta('INSERT INTO citas (socio,servicio,Fecha,Hora) VALUES (?,?,?,?)', 'iiss', $socio, (int) $_POST['servicio'], $fecha, $hora);
        echo '<p>Cita guardada.</p>';
    }
}
$mes = $_GET['mes'] ?? date('Y-m');
if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $mes))
    $mes = date('Y-m');
$inicio = new DateTime($mes . '-01');
$fin = (clone $inicio)->modify('+1 month');
$anterior = (clone $inicio)->modify('-1 month')->format('Y-m');
$siguiente = $fin->format('Y-m');
$base = 'SELECT c.*,s.Nombre,s.`Teléfono`,v.`Descripción` FROM citas c JOIN socio s ON c.socio=s.Id JOIN servicio v ON c.servicio=v.Id';
$mesCitas = filas($base . ' WHERE c.Fecha>=? AND c.Fecha<? ORDER BY c.Fecha,c.Hora', 'ss', $inicio->format('Y-m-d'), $fin->format('Y-m-d'));
$conteo = [];
foreach ($mesCitas as $c)
    $conteo[$c['Fecha']] = ($conteo[$c['Fecha']] ?? 0) + 1;
?>
<p><a href="?seccion=citas&mes=<?= $anterior ?>">Anterior</a> | <?= h($mes) ?> | <a
        href="?seccion=citas&mes=<?= $siguiente ?>">Siguiente</a></p>
<form method="get"><input type="hidden" name="seccion" value="citas"><input type="month" name="mes"
        value="<?= h($mes) ?>"><button>Ir al mes</button></form>
<div class="calendario">
    <?php foreach (['L', 'M', 'X', 'J', 'V', 'S', 'D'] as $d)
        echo '<b>' . $d . '</b>';
    for ($i = 1; $i < (int) $inicio->format('N'); $i++)
        echo '<span></span>';
    for ($i = 1; $i <= (int) $inicio->format('t'); $i++) {
        $f = $mes . '-' . str_pad($i, 2, '0', STR_PAD_LEFT);
        echo '<a class="' . (isset($conteo[$f]) ? 'ocupado' : '') . '" href="?seccion=citas&mes=' . $mes . '&dia=' . $f . '">' . $i . (isset($conteo[$f]) ? ' (' . $conteo[$f] . ')' : '') . '</a>';
    } ?>
</div>
<form method="get"><input type="hidden" name="seccion" value="citas"><input name="buscar"
        placeholder="Socio o servicio"><input type="date" name="fecha"><button>Buscar</button></form>
<?php
$citas = $mesCitas;
if (!empty($_GET['dia']))
    $citas = filas($base . ' WHERE c.Fecha=? ORDER BY c.Hora', 's', $_GET['dia']);
if (isset($_GET['buscar'])) {
    $b = '%' . $_GET['buscar'] . '%';
    $f = $_GET['fecha'] ?? '';
    $citas = filas($base . ' WHERE (s.Nombre LIKE ? OR v.`Descripción` LIKE ?) AND (?=\'\' OR c.Fecha=?) ORDER BY c.Fecha,c.Hora', 'ssss', $b, $b, $f, $f);
}
?>
<table>
    <tr>
        <th>Fecha</th>
        <th>Hora</th>
        <th>Socio</th>
        <th>Teléfono</th>
        <th>Servicio</th>
        <th></th>
    </tr><?php foreach ($citas as $c) { ?>
        <tr>
            <td><?= h($c['Fecha']) ?></td>
            <td><?= h($c['Hora']) ?></td>
            <td><?= h($c['Nombre']) ?></td>
            <td><?= h($c['Teléfono']) ?></td>
            <td><?= h($c['Descripción']) ?></td>
            <td><?php if ($c['Fecha'] > $hoy) { ?>
                    <form method="post" action="?seccion=citas"><input type="hidden" name="socio"
                            value="<?= $c['socio'] ?>"><input type="hidden" name="Fecha" value="<?= h($c['Fecha']) ?>"><input
                            type="hidden" name="Hora" value="<?= h($c['Hora']) ?>"><button name="borrar"
                            value="1">Cancelar</button></form><?php } ?>
            </td>
        </tr><?php } ?>
</table>
<h3>Nueva cita</h3>
<form method="post" action="?seccion=citas">
    <?php opciones(filas('SELECT Id,Nombre FROM socio WHERE Id<>0 ORDER BY Nombre'), 'socio', 'Nombre');
    opciones(filas('SELECT Id,`Descripción` FROM servicio ORDER BY `Descripción`'), 'servicio', 'Descripción'); ?><label>Fecha<input
            type="date" name="Fecha" min="<?= $hoy ?>"
            required></label><?php campo('Hora', '', 'time'); ?><button>Guardar</button></form>