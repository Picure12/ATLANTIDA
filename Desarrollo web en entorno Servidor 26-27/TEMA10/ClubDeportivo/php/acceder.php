<?php if (!function_exists('menu')) { http_response_code(403); exit; } ?>
<h2>Acceder</h2>
<p><?= h($error ?? '') ?></p>
<form method="post">
    <?php campo('usuario'); campo('password','','password'); ?>
    <button>Entrar</button>
</form>
