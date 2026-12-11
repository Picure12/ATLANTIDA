<?php if (!function_exists('menu')) { http_response_code(403); exit; } ?>
<h2>Mis citas</h2>
<?php
$mes = $_GET['mes'] ?? date('Y-m');
if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/',$mes)) $mes=date('Y-m');
$inicio = new DateTime($mes.'-01');
$fin = (clone $inicio)->modify('+1 month');
$anterior = (clone $inicio)->modify('-1 month')->format('Y-m');
$siguiente = $fin->format('Y-m');
$citas = filas('SELECT c.Fecha,c.Hora,v.`Descripción` FROM citas c JOIN servicio v ON c.servicio=v.Id WHERE c.socio=? AND c.Fecha>=? AND c.Fecha<? ORDER BY c.Fecha,c.Hora','iss',$_SESSION['id'],$inicio->format('Y-m-d'),$fin->format('Y-m-d'));
$conteo=[];
foreach ($citas as $c) $conteo[$c['Fecha']]=($conteo[$c['Fecha']] ?? 0)+1;
?>
<p><a href="?seccion=mis_citas&mes=<?= $anterior ?>">Anterior</a> | <?= h($mes) ?> | <a href="?seccion=mis_citas&mes=<?= $siguiente ?>">Siguiente</a></p>
<form method="get"><input type="hidden" name="seccion" value="mis_citas"><input type="month" name="mes" value="<?= h($mes) ?>"><button>Ir al mes</button></form>
<div class="calendario">
<?php
foreach (['L','M','X','J','V','S','D'] as $d) echo '<b>'.$d.'</b>';
for ($i=1;$i<(int)$inicio->format('N');$i++) echo '<span></span>';
for ($i=1;$i<=(int)$inicio->format('t');$i++) {
    $f=$mes.'-'.str_pad($i,2,'0',STR_PAD_LEFT);
    echo '<a class="'.(isset($conteo[$f])?'ocupado':'').'" href="?seccion=mis_citas&mes='.$mes.'&dia='.$f.'">'.$i.(isset($conteo[$f])?' ('.$conteo[$f].')':'').'</a>';
}
?>
</div>
<table><tr><th>Servicio</th><th>Fecha</th><th>Hora</th></tr>
<?php foreach ($citas as $c) { if (!empty($_GET['dia']) && $_GET['dia']!==$c['Fecha']) continue; ?>
<tr><td><?= h($c['Descripción']) ?></td><td><?= h($c['Fecha']) ?></td><td><?= h($c['Hora']) ?></td></tr>
<?php } ?></table>
