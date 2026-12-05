<?php
declare(strict_types=1);

// Configuración segura de sesión HTTP
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/app/modelos/UsuarioModelo.php';
require_once __DIR__ . '/app/modelos/GrupoModelo.php';
require_once __DIR__ . '/app/modelos/TicketModelo.php';
require_once __DIR__ . '/app/modelos/BitacoraModelo.php';
require_once __DIR__ . '/app/controladores/AuthControlador.php';
require_once __DIR__ . '/app/controladores/UsuarioControlador.php';
require_once __DIR__ . '/app/controladores/GrupoControlador.php';
require_once __DIR__ . '/app/controladores/TicketControlador.php';
require_once __DIR__ . '/app/controladores/ReporteControlador.php';

$db   = Conexion::obtenerConexion();
$ruta = (string)($_GET['ruta'] ?? 'login');

switch ($ruta) {
    case 'login':
        (new AuthControlador($db))->login();
        break;

    case 'logout':
        (new AuthControlador($db))->logout();
        break;

    case 'panel':
        (new AuthControlador($db))->panel();
        break;

    case 'tickets_listado':
        (new TicketControlador($db))->listado();
        break;

    case 'tickets_crear':
        (new TicketControlador($db))->crear();
        break;

    case 'tickets_detalle':
        (new TicketControlador($db))->detalle();
        break;

    case 'admin_usuarios':
        (new UsuarioControlador($db))->index();
        break;

    case 'admin_grupos':
        (new GrupoControlador($db))->index();
        break;

    case 'admin_reportes':
        (new ReporteControlador($db))->index();
        break;

    default:
        header('Location: index.php?ruta=login');
        exit;
}
