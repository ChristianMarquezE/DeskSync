<?php
declare(strict_types=1);

class ReporteControlador
{
    private TicketModelo $ticketModelo;
    private UsuarioModelo $usuarioModelo;

    public function __construct(PDO $db)
    {
        $this->ticketModelo  = new TicketModelo($db);
        $this->usuarioModelo = new UsuarioModelo($db);
    }

    public function index(): void
    {
        AuthControlador::exigirRol(['Encargado']);

        $desde      = (string)($_GET['desde'] ?? date('Y-m-01'));
        $hasta      = (string)($_GET['hasta'] ?? date('Y-m-d'));
        $estado     = (string)($_GET['estado'] ?? '');
        $runTecnico = (string)($_GET['tecnico'] ?? '');

        $registros = $this->ticketModelo->obtenerReporte($desde, $hasta, $estado, $runTecnico);
        $tecnicos  = $this->usuarioModelo->listarTecnicosActivos();

        $total     = count($registros);
        $abiertos  = 0;
        $pendientes = 0;
        $resueltos = 0;
        $cerrados  = 0;

        foreach ($registros as $item) {
            match ($item['estado']) {
                'Abierto'   => $abiertos++,
                'Pendiente' => $pendientes++,
                'Resuelto'  => $resueltos++,
                'Cerrado'   => $cerrados++,
                default     => null,
            };
        }

        $porcentajeResueltos = $total > 0 ? round((($resueltos + $cerrados) / $total) * 100) : 0;

        $tituloPagina = 'Reportes Consolidados — DeskSync';
        require __DIR__ . '/../vistas/admin/reportes.php';
    }
}
