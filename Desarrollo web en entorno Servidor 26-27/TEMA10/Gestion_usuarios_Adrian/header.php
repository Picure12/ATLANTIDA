<?php
require_once 'sesion.php';
require_once 'utilidades.php';
$pagina_actual = basename($_SERVER['PHP_SELF']);
$privilegios = true;
?>
<header>
    <div class="header-content">
        <h1>Bienvenido a Mi Página Web</h1>
        <?php
        if (isset($_SESSION['usuario_id'])) {
            echo formulario_sesion_iniciada(htmlspecialchars($_SESSION['nombre']));
        } else {
            echo formulario_para_iniciar_sesion($pagina_actual);
        }
        ?>
    </div>
</header>
<?php
echo menu_navegacion();
if (isset($_GET['error'])) echo '<p>Usuario o contraseña incorrectos</p>';
if (!isset($_SESSION['usuario_id']) && !in_array($pagina_actual, ['index.php','usuarios.php'])) {
    echo '<h2>Tienes que tener cuenta para estar aquí</h2>';
    $privilegios = false;
} elseif ($pagina_actual == 'servicios.php' && !in_array($_SESSION['tipo'] ?? '', ['admin','socio'])) {
    echo '<h2>Tienes que ser admin o socio para estar aquí</h2>';
    $privilegios = false;
}
if (!$privilegios) exit();
