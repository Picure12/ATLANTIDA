<?php if (!function_exists('menu')) { http_response_code(403); exit; } ?>
<h2>Testimonios</h2>
<?php
if (socio() && $_SERVER['REQUEST_METHOD'] === 'POST') {
    consulta('INSERT INTO testimonio (Autor,Contenido,fecha) VALUES (?,?,?)', 'iss', $_SESSION['id'], $_POST['Contenido'], date('Y-m-d'));
    echo '<p>Testimonio guardado.</p>';
}
foreach (filas('SELECT t.*,s.Nombre FROM testimonio t JOIN socio s ON t.Autor=s.Id ORDER BY t.fecha DESC,t.Id DESC') as $t)
    echo '<article><h3>' . h($t['Nombre']) . '</h3><small>' . h($t['fecha']) . '</small><p>' . h($t['Contenido']) . '</p></article>';
?>
<?php if (socio()) { ?><h3>Nuevo testimonio</h3>
<form method="post">
    <label>Contenido<textarea
            name="Contenido" required></textarea></label><button>Guardar</button></form><?php } ?>