<?php
// Cambiar el puerto si MySQL utiliza otro.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = new mysqli('localhost', 'root', '', 'club_deportivo_sesiones', 3307);
$db->set_charset('utf8mb4');
date_default_timezone_set('Europe/Madrid');
