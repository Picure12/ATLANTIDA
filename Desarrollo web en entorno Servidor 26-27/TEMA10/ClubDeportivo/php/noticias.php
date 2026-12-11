<?php if (!function_exists('menu')) { http_response_code(403); exit; } ?>
<h2>Noticias</h2>
<?php
if (admin() && $_SERVER['REQUEST_METHOD'] === 'POST') {
    consulta('INSERT INTO noticia (Titulo,Contenido,Imagen,`Fecha publicación`) VALUES (?,?,?,?)', 'ssss', $_POST['Titulo'], $_POST['Contenido'], foto('Imagen'), $_POST['fecha']);
    echo '<p>Noticia guardada.</p>';
}
if (isset($_GET['id'])) {
    foreach (filas('SELECT * FROM noticia WHERE Id=?', 'i', (int) $_GET['id']) as $n)
        noticia($n, true);
    echo '<a href="?seccion=noticias">Volver</a>';
    return;
}
$total = (int) filas('SELECT COUNT(*) AS total FROM noticia')[0]['total'];
$paginas = max(1, (int) ceil($total / 4));
$pagina = max(1, min($paginas, (int) ($_GET['pagina'] ?? 1)));
foreach (filas('SELECT * FROM noticia ORDER BY `Fecha publicación` DESC,Id DESC LIMIT 4 OFFSET ?', 'i', ($pagina - 1) * 4) as $n)
    noticia($n);
for ($i = 1; $i <= $paginas; $i++)
    echo '<a class="pagina" href="?seccion=noticias&pagina=' . $i . '">' . $i . '</a> ';
?>
<?php if (admin()) { ?><h3>Nueva noticia</h3>
<form method="post" enctype="multipart/form-data">
    <?php campo('Titulo');
    campo('fecha', date('Y-m-d'), 'date'); ?><label>Contenido<textarea name="Contenido"
            required></textarea></label><label>Imagen<input type="file" name="Imagen"
            accept="image/*"></label><button>Guardar</button></form><?php } ?>