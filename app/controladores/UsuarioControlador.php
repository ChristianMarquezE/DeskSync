<?php
declare(strict_types=1);

class UsuarioControlador
{
    private UsuarioModelo $usuarioModelo;

    public function __construct(PDO $db)
    {
        $this->usuarioModelo = new UsuarioModelo($db);
    }

    public function index(): void
    {
        AuthControlador::exigirRol(['Encargado']);

        $mensajeExito = null;
        $mensajeError = null;
        $usuarioEditar = null;

        if (isset($_GET['editar'])) {
            $usuarioEditar = $this->usuarioModelo->buscarPorRun((string)$_GET['editar']);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            AuthControlador::validarCsrf();
            $accion = (string)($_POST['accion'] ?? '');

            if ($accion === 'crear') {
                $run        = strtoupper(trim((string)($_POST['run'] ?? '')));
                $nombre     = trim((string)($_POST['nombre_completo'] ?? ''));
                $correo     = strtolower(trim((string)($_POST['correo'] ?? '')));
                $rol        = (string)($_POST['rol'] ?? 'Solicitante');
                $contrasena = (string)($_POST['contrasena'] ?? '');

                if (!self::validarRunChileno($run)) {
                    $mensajeError = 'El RUN ingresado no es válido (dígito verificador incorrecto).';
                } elseif ($nombre === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                    $mensajeError = 'Debe completar nombre completo y un correo electrónico válido.';
                } elseif (strlen($contrasena) < 6) {
                    $mensajeError = 'La contraseña inicial debe tener al menos 6 caracteres.';
                } elseif (!in_array($rol, ['Solicitante', 'Técnico', 'Encargado'], true)) {
                    $mensajeError = 'Perfil operativo no válido.';
                } elseif ($this->usuarioModelo->existeRunOCorreo($run, $correo)) {
                    $mensajeError = 'Ya existe una cuenta registrada con ese RUN o correo electrónico.';
                } else {
                    $this->usuarioModelo->crear($run, $nombre, $correo, $contrasena, $rol);
                    $mensajeExito = 'Colaborador registrado exitosamente en la nómina.';
                }
            } elseif ($accion === 'actualizar') {
                $run        = strtoupper(trim((string)($_POST['run'] ?? '')));
                $nombre     = trim((string)($_POST['nombre_completo'] ?? ''));
                $correo     = strtolower(trim((string)($_POST['correo'] ?? '')));
                $rol        = (string)($_POST['rol'] ?? 'Solicitante');
                $contrasena = (string)($_POST['contrasena'] ?? '');

                if ($nombre === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                    $mensajeError = 'Complete todos los campos obligatorios correctamente.';
                } elseif ($contrasena !== '' && strlen($contrasena) < 6) {
                    $mensajeError = 'La nueva contraseña debe tener al menos 6 caracteres.';
                } elseif ($this->usuarioModelo->existeRunOCorreo($run, $correo, $run)) {
                    $mensajeError = 'El correo electrónico ya está asociado a otro colaborador.';
                } else {
                    $this->usuarioModelo->actualizar($run, $nombre, $correo, $rol, $contrasena);
                    $mensajeExito = 'Datos del colaborador actualizados correctamente.';
                    $usuarioEditar = null;
                }
            } elseif ($accion === 'cambiar_estado') {
                $runTarget   = strtoupper(trim((string)($_POST['run'] ?? '')));
                $nuevoEstado = (string)($_POST['nuevo_estado'] ?? 'Inactivo');

                if ($runTarget === $_SESSION['usuario']['run']) {
                    $mensajeError = 'No puede desactivar su propia cuenta activa.';
                } elseif (in_array($nuevoEstado, ['Activo', 'Inactivo'], true)) {
                    $this->usuarioModelo->cambiarEstado($runTarget, $nuevoEstado);
                    $mensajeExito = "Vigencia del usuario {$runTarget} actualizada a {$nuevoEstado}.";
                }
            }
        }

        $usuarios = $this->usuarioModelo->listarTodos();
        $tituloPagina = 'Administración de Usuarios — DeskSync';
        require __DIR__ . '/../vistas/admin/usuarios.php';
    }

    public static function validarRunChileno(string $run): bool
    {
        $run = strtoupper(trim($run));
        if (!preg_match('/^[0-9]{7,8}-[0-9K]$/', $run)) {
            return false;
        }

        [$cuerpo, $dvIngresado] = explode('-', $run);
        $suma = 0;
        $multiplo = 2;

        for ($i = strlen($cuerpo) - 1; $i >= 0; $i--) {
            $suma += (int)$cuerpo[$i] * $multiplo;
            $multiplo = ($multiplo < 7) ? $multiplo + 1 : 2;
        }

        $resto = 11 - ($suma % 11);
        $dvCalculado = match ($resto) {
            11      => '0',
            10      => 'K',
            default => (string)$resto,
        };

        return $dvIngresado === $dvCalculado;
    }
}
