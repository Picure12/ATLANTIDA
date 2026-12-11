<?php if (!function_exists('menu')) { http_response_code(403); exit; } ?>
<h2>Bienvenido al club</h2>
<p>Gestiona los socios, actividades y citas del club.</p>
<h2>Últimas noticias</h2>
<?php foreach (filas('SELECT * FROM noticia WHERE `Fecha publicación` <= CURDATE() ORDER BY `Fecha publicación` DESC, Id DESC LIMIT 3') as $n)
    noticia($n); ?>
<h2>Opiniones de socios</h2>
<?php foreach (filas('SELECT t.Contenido, s.Nombre FROM testimonio t JOIN socio s ON t.Autor=s.Id ORDER BY RAND() LIMIT 1') as $t)
    echo '<p>' . h($t['Contenido']) . ' — ' . h($t['Nombre']) . '</p>'; ?>
<h2>Contacto</h2>
<form>
    <label>Nombre<input>
</label>
<label>Mensaje<textarea></textarea>
</label>
<button type="button">Enviar</button>
</form>