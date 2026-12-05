<?php
declare(strict_types=1);

class AuthControlador
{
    private UsuarioModelo $usuarioModelo;

    public function __construct(PDO $db)
    {
        $this->usuarioModelo = new UsuarioModelo($db);
    }

    public function login(): void
    {
        if (isset($_SESSION['usuario'])) {
            header('Location: index.php?ruta=panel');
            exit;
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            self::validarCsrf();

            $identificador = trim((string)($_POST['identificador'] ?? ''));
            $contrasena    = (string)($_POST['contrasena'] ?? '');

            if ($identificador === '' || $contrasena === '') {
                $error = 'Debe ingresar su RUN o correo electrónico y su contraseña.';
            } else {
                $usuario = $this->usuarioModelo->buscarPorIdentificador($identificador);

                if (!$usuario || !password_verify($contrasena, $usuario['contrasena_hash'])) {
                    $error = 'Credenciales inválidas. Verifique sus datos e intente nuevamente.';
                } elseif ($usuario['estado'] !== 'Activo') {
                    $error = 'Cuenta desactivada. Contacte al encargado del sistema.';
                } else {
                    session_regenerate_id(true);
                    $_SESSION['usuario'] = [
                        'run'             => $usuario['run'],
                        'nombre_completo' => $usuario['nombre_completo'],
                        'correo'          => $usuario['correo'],
                        'rol'             => $usuario['rol'],
                    ];
                    $_SESSION['ultimo_acceso'] = time();
                    header('Location: index.php?ruta=panel');
                    exit;
                }
            }
        }

        $tituloPagina = 'Iniciar Sesión — DeskSync';
        require __DIR__ . '/../vistas/auth/login.php';
    }

    public function panel(): void
    {
        self::exigirAutenticacion();
        $tituloPagina = 'Panel Principal — DeskSync';
        require __DIR__ . '/../vistas/panel.php';
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
        header('Location: index.php?ruta=login');
        exit;
    }

    public static function exigirAutenticacion(): void
    {
        if (!isset($_SESSION['usuario'])) {
            header('Location: index.php?ruta=login');
            exit;
        }

        // Expiración por inactividad (30 minutos)
        $tiempoInactivo = time() - (int)($_SESSION['ultimo_acceso'] ?? time());
        if ($tiempoInactivo > 1800) {
            session_unset();
            session_destroy();
            header('Location: index.php?ruta=login');
            exit;
        }
        $_SESSION['ultimo_acceso'] = time();
    }

    public static function exigirRol(array $rolesPermitidos): void
    {
        self::exigirAutenticacion();
        $rolActual = $_SESSION['usuario']['rol'] ?? '';
        if (!in_array($rolActual, $rolesPermitidos, true)) {
            self::denegarAcceso();
        }
    }

    public static function denegarAcceso(): void
    {
        http_response_code(403);
        header('Content-Type: text/plain; charset=utf-8');
        exit('Acceso denegado: su perfil operativo no tiene permisos para este módulo.');
    }

    public static function obtenerTokenCsrf(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function validarCsrf(): void
    {
        $tokenPost = (string)($_POST['csrf_token'] ?? '');
        $tokenSess = (string)($_SESSION['csrf_token'] ?? '');
        if ($tokenPost === '' || !hash_equals($tokenSess, $tokenPost)) {
            http_response_code(403);
            exit('Solicitud rechazada por validación de seguridad (CSRF).');
        }
    }
}
