<?php
declare(strict_types=1);

class TicketControlador
{
    private PDO $db;
    private TicketModelo $ticketModelo;
    private GrupoModelo $grupoModelo;
    private UsuarioModelo $usuarioModelo;
    private BitacoraModelo $bitacoraModelo;

    public function __construct(PDO $db)
    {
        $this->db             = $db;
        $this->ticketModelo   = new TicketModelo($db);
        $this->grupoModelo    = new GrupoModelo($db);
        $this->usuarioModelo  = new UsuarioModelo($db);
        $this->bitacoraModelo = new BitacoraModelo($db);
    }

    public function listado(): void
    {
        AuthControlador::exigirAutenticacion();

        $rol        = $_SESSION['usuario']['rol'];
        $runUsuario = $_SESSION['usuario']['run'];

        $filtros = [
            'codigo'    => trim((string)($_GET['codigo'] ?? '')),
            'estado'    => trim((string)($_GET['estado'] ?? '')),
            'prioridad' => trim((string)($_GET['prioridad'] ?? '')),
        ];

        $tickets = $this->ticketModelo->listarFiltrados($rol, $runUsuario, $filtros);
        $tituloPagina = 'Bandeja de Tickets — DeskSync';
        require __DIR__ . '/../vistas/tickets/listado.php';
    }

    public function crear(): void
    {
        AuthControlador::exigirRol(['Solicitante', 'Encargado']);

        $mensajeError = null;
        $gruposActivos = $this->grupoModelo->listarActivos();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            AuthControlador::validarCsrf();

            $asunto      = trim((string)($_POST['asunto'] ?? ''));
            $descripcion = trim((string)($_POST['descripcion'] ?? ''));
            $codigoGrupo = strtoupper(trim((string)($_POST['codigo_grupo'] ?? '')));
            $prioridad   = (string)($_POST['prioridad'] ?? 'Media');

            if ($asunto === '' || $descripcion === '' || $codigoGrupo === '') {
                $mensajeError = 'Todos los campos obligatorios deben ser completados.';
            } elseif (!in_array($prioridad, ['Baja', 'Media', 'Alta', 'Crítica'], true)) {
                $mensajeError = 'Nivel de prioridad no válido.';
            } elseif ($this->grupoModelo->buscarPorCodigo($codigoGrupo) === null) {
                $mensajeError = 'El área técnica seleccionada no existe.';
            } else {
                $this->db->beginTransaction();
                try {
                    $codigoTicket   = $this->ticketModelo->generarSiguienteCodigo();
                    $runSolicitante = $_SESSION['usuario']['run'];

                    $this->ticketModelo->crear(
                        $codigoTicket,
                        $asunto,
                        $descripcion,
                        $prioridad,
                        $runSolicitante,
                        $codigoGrupo
                    );

                    $this->bitacoraModelo->registrar(
                        $codigoTicket,
                        $runSolicitante,
                        'Creación',
                        'Ticket registrado por el solicitante en estado Abierto.'
                    );

                    $this->db->commit();
                    $_SESSION['flash_exito'] = "Ticket registrado exitosamente en estado Abierto con código de seguimiento {$codigoTicket}.";
                    header("Location: index.php?ruta=tickets_detalle&codigo={$codigoTicket}");
                    exit;
                } catch (Throwable $e) {
                    $this->db->rollBack();
                    error_log('Error creando ticket DeskSync: ' . $e->getMessage());
                    $mensajeError = 'Ocurrió un error al registrar la incidencia. Intente nuevamente.';
                }
            }
        }

        $tituloPagina = 'Nuevo Ticket — DeskSync';
        require __DIR__ . '/../vistas/tickets/crear.php';
    }

    public function detalle(): void
    {
        AuthControlador::exigirAutenticacion();

        $codigo = strtoupper(trim((string)($_GET['codigo'] ?? '')));
        if ($codigo === '') {
            header('Location: index.php?ruta=tickets_listado');
            exit;
        }

        $ticket = $this->ticketModelo->obtenerDetalle($codigo);
        if ($ticket === null) {
            http_response_code(404);
            exit('El ticket solicitado no existe.');
        }

        // Control Anti-IDOR estricto por perfil operativo
        $rol        = $_SESSION['usuario']['rol'];
        $runUsuario = $_SESSION['usuario']['run'];

        if ($rol === 'Solicitante' && $ticket['run_solicitante'] !== $runUsuario) {
            AuthControlador::denegarAcceso();
        }
        if ($rol === 'Técnico' && $ticket['run_tecnico'] !== $runUsuario) {
            AuthControlador::denegarAcceso();
        }

        $mensajeExito = $_SESSION['flash_exito'] ?? null;
        unset($_SESSION['flash_exito']);
        $mensajeError = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            AuthControlador::validarCsrf();
            $accion = (string)($_POST['accion'] ?? '');

            if ($accion === 'asignar') {
                if ($rol !== 'Encargado') {
                    AuthControlador::denegarAcceso();
                }

                $runTecnico = strtoupper(trim((string)($_POST['run_tecnico'] ?? '')));
                $prioridad  = (string)($_POST['prioridad'] ?? $ticket['prioridad']);
                $tecnicoObj = $this->usuarioModelo->buscarPorRun($runTecnico);

                if (!$tecnicoObj || $tecnicoObj['rol'] !== 'Técnico' || $tecnicoObj['estado'] !== 'Activo') {
                    $mensajeError = 'Debe seleccionar un técnico especialista activo.';
                } elseif (!in_array($prioridad, ['Baja', 'Media', 'Alta', 'Crítica'], true)) {
                    $mensajeError = 'Prioridad seleccionada no válida.';
                } else {
                    $this->ticketModelo->asignarTecnico($codigo, $runTecnico, $prioridad);
                    $this->bitacoraModelo->registrar(
                        $codigo,
                        $runUsuario,
                        'Asignación',
                        "Ticket derivado al especialista {$tecnicoObj['nombre_completo']} (RUN {$runTecnico}) con prioridad {$prioridad}."
                    );
                    $_SESSION['flash_exito'] = 'Asignación registrada correctamente en la bitácora del ticket.';
                    header("Location: index.php?ruta=tickets_detalle&codigo={$codigo}");
                    exit;
                }
            } elseif ($accion === 'cambiar_estado') {
                if (!in_array($rol, ['Técnico', 'Encargado'], true)) {
                    AuthControlador::denegarAcceso();
                }

                $nuevoEstado = (string)($_POST['nuevo_estado'] ?? '');
                $motivo      = trim((string)($_POST['motivo'] ?? ''));

                if (!in_array($nuevoEstado, ['Abierto', 'Pendiente', 'Resuelto', 'Cerrado'], true)) {
                    $mensajeError = 'Estado de ciclo de vida no válido.';
                } elseif ($motivo === '') {
                    $mensajeError = 'Debe ingresar el motivo o diagnóstico de respaldo para la bitácora.';
                } else {
                    $this->ticketModelo->actualizarEstado($codigo, $nuevoEstado);
                    $this->bitacoraModelo->registrar(
                        $codigo,
                        $runUsuario,
                        'Cambio de estado',
                        "Estado actualizado a {$nuevoEstado}: {$motivo}"
                    );
                    $_SESSION['flash_exito'] = "Estado del ticket actualizado a {$nuevoEstado} con respaldo en bitácora.";
                    header("Location: index.php?ruta=tickets_detalle&codigo={$codigo}");
                    exit;
                }
            } elseif ($accion === 'cerrar_ticket') {
                if (!in_array($rol, ['Solicitante', 'Encargado'], true) || $ticket['estado'] !== 'Resuelto') {
                    AuthControlador::denegarAcceso();
                }

                $this->ticketModelo->actualizarEstado($codigo, 'Cerrado');
                $this->bitacoraModelo->registrar(
                    $codigo,
                    $runUsuario,
                    'Cierre',
                    'Conformidad confirmada. Ticket cerrado definitivamente.'
                );
                $_SESSION['flash_exito'] = 'Ticket cerrado y auditado correctamente en la bitácora.';
                header("Location: index.php?ruta=tickets_detalle&codigo={$codigo}");
                exit;
            } elseif ($accion === 'agregar_observacion') {
                $nota = trim((string)($_POST['observacion'] ?? ''));
                if ($nota === '') {
                    $mensajeError = 'Debe ingresar el texto de la observación técnica o comentario.';
                } else {
                    $this->bitacoraModelo->registrar($codigo, $runUsuario, 'Observación', $nota);
                    $_SESSION['flash_exito'] = 'Observación incorporada en la bitácora cronológica.';
                    header("Location: index.php?ruta=tickets_detalle&codigo={$codigo}");
                    exit;
                }
            }
        }

        $ticket           = $this->ticketModelo->obtenerDetalle($codigo);
        $historial        = $this->bitacoraModelo->listarPorTicket($codigo);
        $tecnicosActivos  = ($rol === 'Encargado') ? $this->usuarioModelo->listarTecnicosActivos() : [];
        $tituloPagina     = "Ticket {$codigo} — DeskSync";
        require __DIR__ . '/../vistas/tickets/detalle.php';
    }
}
