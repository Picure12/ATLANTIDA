<?php
function consulta($sql, $tipos = '', ...$datos)
{
    global $db;
    $stmt = $db->prepare($sql);
    if ($tipos !== '')
        $stmt->bind_param($tipos, ...$datos);
    $stmt->execute();
    return $stmt;
}
function filas($sql, $tipos = '', ...$datos)
{
    return consulta($sql, $tipos, ...$datos)->get_result()->fetch_all(MYSQLI_ASSOC);
}
function h($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}
function campo($nombre, $valor = '', $tipo = 'text')
{
    echo '<label>' . h($nombre) . '<input name="' . h($nombre) . '" type="' . h($tipo) . '" value="' . h($valor) . '" required></label>';
}
function foto($nombre, $anterior = 'imagenes/club.svg')
{
    if (empty($_FILES[$nombre]['tmp_name']))
        return $anterior;
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = mime_content_type($_FILES[$nombre]['tmp_name']);
    if (!isset($ext[$mime]))
        throw new Exception('Imagen no válida');
    $ruta = 'imagenes/' . uniqid() . '.' . $ext[$mime];
    if (!move_uploaded_file($_FILES[$nombre]['tmp_name'], $ruta))
        throw new Exception('No se pudo guardar la imagen');
    return $ruta;
}
function opciones($datos, $nombre, $texto)
{
    echo '<label>' . h($nombre) . '<select name="' . h($nombre) . '" required>';
    foreach ($datos as $fila)
        echo '<option value="' . h($fila['Id']) . '">' . h($fila[$texto]) . '</option>';
    echo '</select></label>';
}
function cabecera()
{ ?>
    <!DOCTYPE html>
    <html lang="es">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Club deportivo</title>
        <link rel="stylesheet" href="css/estilo.css">
    </head>

    <body>
        <header>
            <h1>Club Deportivo Granada</h1>
            <nav>
                <?php foreach (['inicio', 'socios', 'servicios', 'testimonios', 'noticias', 'citas'] as $s)
                    echo '<a href="index.php?seccion=' . $s . '">' . ucfirst($s) . '</a>'; ?>
            </nav>
        </header>
        <main>
        <?php }
function pie()
{
    echo '</main><footer>Club Deportivo Granada | Contacto: club@example.com</footer></body></html>';
}
function noticia($n, $completa = false)
{
    echo '<article><img class="noticia" src="' . h($n['Imagen']) . '" alt="Noticia"><h3>' . h($n['Titulo']) . '</h3><small>' . h($n['Fecha publicación']) . '</small><p>' . nl2br(h($completa ? $n['Contenido'] : mb_substr($n['Contenido'], 0, 120) . '...')) . '</p>';
    if (!$completa)
        echo '<a href="index.php?seccion=noticias&id=' . (int) $n['Id'] . '">Leer más</a>';
    echo '</article>';
}
