<?php
declare(strict_types=1);

class GrupoControlador
{
    private GrupoModelo $grupoModelo;

    public function __construct(PDO $db)
    {
        $this->grupoModelo = new GrupoModelo($db);
    }

    public function index(): void
    {
        AuthControlador::exigirRol(['Encargado']);

        $mensajeExito = null;
        $mensajeError = null;
        $grupoEditar  = null;

        if (isset($_GET['editar'])) {
            $grupoEditar = $this->grupoModelo->buscarPorCodigo((string)$_GET['editar']);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            AuthControlador::validarCsrf();
            $accion = (string)($_POST['accion'] ?? '');

            if ($accion === 'crear') {
                $codigo      = strtoupper(trim((string)($_POST['codigo_grupo'] ?? '')));
                $nombre      = trim((string)($_POST['nombre_grupo'] ?? ''));
                $descripcion = trim((string)($_POST['descripcion'] ?? ''));

                if (!preg_match('/^[A-Z0-9\-]{3,20}$/', $codigo)) {
                    $mensajeError = 'El código del grupo debe contener entre 3 y 20 caracteres alfanuméricos o guiones.';
                } elseif ($nombre === '' || $descripcion === '') {
                    $mensajeError = 'Debe ingresar nombre y descripción del área técnica.';
                } elseif ($this->grupoModelo->buscarPorCodigo($codigo) !== null) {
                    $mensajeError = 'Ya existe un grupo técnico con ese código.';
                } else {
                    $this->grupoModelo->crear($codigo, $nombre, $descripcion);
                    $mensajeExito = 'Área técnica creada correctamente.';
                }
            } elseif ($accion === 'actualizar') {
                $codigo      = strtoupper(trim((string)($_POST['codigo_grupo'] ?? '')));
                $nombre      = trim((string)($_POST['nombre_grupo'] ?? ''));
                $descripcion = trim((string)($_POST['descripcion'] ?? ''));

                if ($nombre === '' || $descripcion === '') {
                    $mensajeError = 'Debe completar nombre y descripción del grupo.';
                } else {
                    $this->grupoModelo->actualizar($codigo, $nombre, $descripcion);
                    $mensajeExito = 'Área técnica actualizada correctamente.';
                    $grupoEditar  = null;
                }
            } elseif ($accion === 'cambiar_estado') {
                $codigo      = strtoupper(trim((string)($_POST['codigo_grupo'] ?? '')));
                $nuevoEstado = (string)($_POST['nuevo_estado'] ?? 'Inactivo');
                if (in_array($nuevoEstado, ['Activo', 'Inactivo'], true)) {
                    $this->grupoModelo->cambiarEstado($codigo, $nuevoEstado);
                    $mensajeExito = "Estado del grupo {$codigo} actualizado a {$nuevoEstado}.";
                }
            }
        }

        $grupos = $this->grupoModelo->listarTodos();
        $tituloPagina = 'Grupos de Soporte Técnico — DeskSync';
        require __DIR__ . '/../vistas/admin/grupos.php';
    }
}
