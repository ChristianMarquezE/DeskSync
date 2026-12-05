<?php
declare(strict_types=1);

class GrupoModelo
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function listarTodos(): array
    {
        $sql = 'SELECT codigo_grupo, nombre_grupo, descripcion, estado
                FROM grupo_soporte
                ORDER BY codigo_grupo ASC';
        return $this->db->query($sql)->fetchAll();
    }

    public function listarActivos(): array
    {
        $sql = "SELECT codigo_grupo, nombre_grupo, descripcion
                FROM grupo_soporte
                WHERE estado = 'Activo'
                ORDER BY nombre_grupo ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function buscarPorCodigo(string $codigo): ?array
    {
        $sql = 'SELECT codigo_grupo, nombre_grupo, descripcion, estado
                FROM grupo_soporte
                WHERE codigo_grupo = :codigo
                LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':codigo' => strtoupper(trim($codigo))]);
        $grupo = $stmt->fetch();
        return $grupo ?: null;
    }

    public function crear(string $codigo, string $nombre, string $descripcion): bool
    {
        $sql = 'INSERT INTO grupo_soporte (codigo_grupo, nombre_grupo, descripcion, estado)
                VALUES (:codigo, :nombre, :descripcion, :estado)';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':codigo'      => strtoupper(trim($codigo)),
            ':nombre'      => trim($nombre),
            ':descripcion' => trim($descripcion),
            ':estado'      => 'Activo',
        ]);
    }

    public function actualizar(string $codigo, string $nombre, string $descripcion): bool
    {
        $sql = 'UPDATE grupo_soporte
                SET nombre_grupo = :nombre, descripcion = :descripcion
                WHERE codigo_grupo = :codigo';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre'      => trim($nombre),
            ':descripcion' => trim($descripcion),
            ':codigo'      => strtoupper(trim($codigo)),
        ]);
    }

    public function cambiarEstado(string $codigo, string $estado): bool
    {
        $sql = 'UPDATE grupo_soporte SET estado = :estado WHERE codigo_grupo = :codigo';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':estado' => $estado,
            ':codigo' => strtoupper(trim($codigo)),
        ]);
    }
}
