<?php
session_start();
function conectado() { return isset($_SESSION['id']); }
function admin() { return conectado() && $_SESSION['id'] === 0; }
function socio() { return conectado() && !admin(); }
function menu() {
    $m = ['inicio'=>'Inicio','servicios'=>'Servicios','testimonios'=>'Testimonios'];
    if (admin()) $m += ['socios'=>'Socios','citas'=>'Citas','noticias'=>'Noticias','productos'=>'Productos'];
    if (socio()) $m += ['mis_datos'=>'Mis datos personales','mis_citas'=>'Mis citas','noticias'=>'Noticias','productos'=>'Productos'];
    if (conectado()) $m['salir'] = 'Cerrar sesión de '.$_SESSION['nombre'];
    else $m['acceder'] = 'Acceder';
    return $m;
}
