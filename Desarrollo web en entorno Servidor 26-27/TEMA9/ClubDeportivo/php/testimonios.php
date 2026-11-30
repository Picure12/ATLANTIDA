<h2>Testimonios</h2>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    consulta('INSERT INTO testimonio (Autor,Contenido,fecha) VALUES (?,?,?)', 'iss', (int) $_POST['Autor'], $_POST['Contenido'], $_POST['fecha']);
    echo '<p>Testimonio guardado.</p>';
}
foreach (filas('SELECT t.*,s.Nombre FROM testimonio t JOIN socio s ON t.Autor=s.Id ORDER BY t.fecha DESC,t.Id DESC') as $t)
    echo '<article><h3>' . h($t['Nombre']) . '</h3><small>' . h($t['fecha']) . '</small><p>' . h($t['Contenido']) . '</p></article>';
?>
<h3>Nuevo testimonio</h3>
<form method="post">
    <?php opciones(filas('SELECT Id,Nombre FROM socio ORDER BY Nombre'), 'Autor', 'Nombre');
    campo('fecha', date('Y-m-d'), 'date'); ?><label>Contenido<textarea
            name="Contenido" required></textarea></label><button>Guardar</button></form>