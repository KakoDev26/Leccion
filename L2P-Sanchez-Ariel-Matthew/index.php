
<?php
require_once 'controlador/UsuarioControlador.php';

session_start();
$accion = $_GET['accion'] ?? 'login';
$usuarioCtrl = new UsuarioControlador();
switch ($accion) {
    case 'login':
        include 'vista/login.php';
        break;
    case 'procesarLogin':
        $usuarioCtrl->procesarLogin($_POST['usuario'], $_POST['clave']);
        break;
    case 'menu':
        include 'vista/menu.php';
}
