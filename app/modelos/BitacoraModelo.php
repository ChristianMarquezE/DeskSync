<?php
declare(strict_types=1);

class BitacoraModelo
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Patrón INSERT-only: registros inmutables de auditoría.
     */
    public function registrar(string $codigoTicket, string $runAutor, string $tipoEvento, string $observacion): bool
    {
        $sql = 'INSERT INTO bitacora (codigo_ticket, run_autor, tipo_evento, observacion)
                VALUES (:codigo, :autor, :evento, :observacion)';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':codigo'      => $codigoTicket,
            ':autor'       => $runAutor,
            ':evento'      => trim($tipoEvento),
            ':observacion' => trim($observacion),
        ]);
    }

    public function listarPorTicket(string $codigoTicket): array
    {
        $sql = 'SELECT b.id_bitacora, b.tipo_evento, b.observacion, b.fecha_registro,
                       u.nombre_completo AS nombre_autor, u.rol AS rol_autor
                FROM bitacora b
                INNER JOIN usuario u ON b.run_autor = u.run
                WHERE b.codigo_ticket = :codigo
                ORDER BY b.fecha_registro ASC, b.id_bitacora ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':codigo' => $codigoTicket]);
        return $stmt->fetchAll();
    }
}
