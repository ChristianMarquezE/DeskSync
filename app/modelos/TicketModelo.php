<?php
declare(strict_types=1);

class TicketModelo
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function generarSiguienteCodigo(): string
    {
        $anio = date('Y');
        $prefijo = "TCK-{$anio}-";
        $sql = 'SELECT codigo_ticket FROM ticket
                WHERE codigo_ticket LIKE :prefijo
                ORDER BY codigo_ticket DESC
                LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':prefijo' => $prefijo . '%']);
        $ultimo = $stmt->fetchColumn();

        if ($ultimo === false) {
            return $prefijo . '0001';
        }

        $correlativo = (int)substr((string)$ultimo, -4) + 1;
        return $prefijo . str_pad((string)$correlativo, 4, '0', STR_PAD_LEFT);
    }

    public function crear(string $codigo, string $asunto, string $descripcion, string $prioridad, string $runSolicitante, string $codigoGrupo): bool
    {
        $sql = 'INSERT INTO ticket (codigo_ticket, asunto, descripcion, prioridad, estado, run_solicitante, codigo_grupo)
                VALUES (:codigo, :asunto, :descripcion, :prioridad, :estado, :solicitante, :grupo)';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':codigo'      => $codigo,
            ':asunto'      => trim($asunto),
            ':descripcion' => trim($descripcion),
            ':prioridad'   => $prioridad,
            ':estado'      => 'Abierto',
            ':solicitante' => $runSolicitante,
            ':grupo'       => $codigoGrupo,
        ]);
    }

    public function listarFiltrados(string $rol, string $runUsuario, array $filtros = []): array
    {
        $condiciones = [];
        $parametros  = [];

        if ($rol === 'Solicitante') {
            $condiciones[] = 't.run_solicitante = :run_usuario';
            $parametros[':run_usuario'] = $runUsuario;
        } elseif ($rol === 'Técnico') {
            $condiciones[] = 't.run_tecnico = :run_usuario';
            $parametros[':run_usuario'] = $runUsuario;
        }

        if (!empty($filtros['codigo'])) {
            $condiciones[] = 't.codigo_ticket LIKE :codigo';
            $parametros[':codigo'] = '%' . strtoupper(trim($filtros['codigo'])) . '%';
        }

        if (!empty($filtros['estado'])) {
            $condiciones[] = 't.estado = :estado';
            $parametros[':estado'] = $filtros['estado'];
        }

        if (!empty($filtros['prioridad'])) {
            $condiciones[] = 't.prioridad = :prioridad';
            $parametros[':prioridad'] = $filtros['prioridad'];
        }

        $where = count($condiciones) > 0 ? 'WHERE ' . implode(' AND ', $condiciones) : '';

        $sql = "SELECT t.codigo_ticket, t.asunto, t.prioridad, t.estado,
                       t.fecha_creacion, t.fecha_actualizacion,
                       t.run_solicitante, t.run_tecnico,
                       g.nombre_grupo,
                       s.nombre_completo AS nombre_solicitante,
                       tec.nombre_completo AS nombre_tecnico
                FROM ticket t
                INNER JOIN grupo_soporte g ON t.codigo_grupo = g.codigo_grupo
                INNER JOIN usuario s ON t.run_solicitante = s.run
                LEFT JOIN usuario tec ON t.run_tecnico = tec.run
                {$where}
                ORDER BY FIELD(t.prioridad, 'Crítica', 'Alta', 'Media', 'Baja'), t.fecha_creacion DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($parametros);
        return $stmt->fetchAll();
    }

    public function obtenerDetalle(string $codigoTicket): ?array
    {
        $sql = 'SELECT t.codigo_ticket, t.asunto, t.descripcion, t.prioridad, t.estado,
                       t.fecha_creacion, t.fecha_actualizacion,
                       t.run_solicitante, t.run_tecnico, t.codigo_grupo,
                       g.nombre_grupo,
                       s.nombre_completo AS nombre_solicitante,
                       tec.nombre_completo AS nombre_tecnico
                FROM ticket t
                INNER JOIN grupo_soporte g ON t.codigo_grupo = g.codigo_grupo
                INNER JOIN usuario s ON t.run_solicitante = s.run
                LEFT JOIN usuario tec ON t.run_tecnico = tec.run
                WHERE t.codigo_ticket = :codigo
                LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':codigo' => strtoupper(trim($codigoTicket))]);
        $ticket = $stmt->fetch();
        return $ticket ?: null;
    }

    public function asignarTecnico(string $codigoTicket, string $runTecnico, string $prioridad): bool
    {
        $sql = 'UPDATE ticket
                SET run_tecnico = :tecnico, prioridad = :prioridad, fecha_actualizacion = NOW()
                WHERE codigo_ticket = :codigo';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':tecnico'   => $runTecnico,
            ':prioridad' => $prioridad,
            ':codigo'    => $codigoTicket,
        ]);
    }

    public function actualizarEstado(string $codigoTicket, string $nuevoEstado): bool
    {
        $sql = 'UPDATE ticket
                SET estado = :estado, fecha_actualizacion = NOW()
                WHERE codigo_ticket = :codigo';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':estado' => $nuevoEstado,
            ':codigo' => $codigoTicket,
        ]);
    }

    public function obtenerReporte(string $desde, string $hasta, string $estado = '', string $runTecnico = ''): array
    {
        $condiciones = ['DATE(t.fecha_creacion) BETWEEN :desde AND :hasta'];
        $parametros  = [
            ':desde' => $desde,
            ':hasta' => $hasta,
        ];

        if ($estado !== '') {
            $condiciones[] = 't.estado = :estado';
            $parametros[':estado'] = $estado;
        }

        if ($runTecnico !== '') {
            $condiciones[] = 't.run_tecnico = :tecnico';
            $parametros[':tecnico'] = $runTecnico;
        }

        $where = 'WHERE ' . implode(' AND ', $condiciones);

        $sql = "SELECT t.codigo_ticket, t.asunto, t.prioridad, t.estado,
                       t.fecha_creacion, t.fecha_actualizacion,
                       g.nombre_grupo,
                       s.nombre_completo AS nombre_solicitante,
                       tec.nombre_completo AS nombre_tecnico
                FROM ticket t
                INNER JOIN grupo_soporte g ON t.codigo_grupo = g.codigo_grupo
                INNER JOIN usuario s ON t.run_solicitante = s.run
                LEFT JOIN usuario tec ON t.run_tecnico = tec.run
                {$where}
                ORDER BY t.fecha_creacion DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($parametros);
        return $stmt->fetchAll();
    }
}
