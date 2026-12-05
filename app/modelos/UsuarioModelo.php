<?php
declare(strict_types=1);

class UsuarioModelo
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function buscarPorIdentificador(string $identificador): ?array
    {
        $sql = 'SELECT run, nombre_completo, correo, contrasena_hash, rol, estado
                FROM usuario
                WHERE run = :run OR correo = :correo
                LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':run'    => strtoupper(trim($identificador)),
            ':correo' => strtolower(trim($identificador)),
        ]);
        $usuario = $stmt->fetch();
        return $usuario ?: null;
    }

    public function buscarPorRun(string $run): ?array
    {
        $sql = 'SELECT run, nombre_completo, correo, rol, estado, fecha_creacion
                FROM usuario
                WHERE run = :run
                LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':run' => strtoupper(trim($run))]);
        $usuario = $stmt->fetch();
        return $usuario ?: null;
    }

    public function listarTodos(): array
    {
        $sql = 'SELECT run, nombre_completo, correo, rol, estado, fecha_creacion
                FROM usuario
                ORDER BY fecha_creacion ASC';
        return $this->db->query($sql)->fetchAll();
    }

    public function listarTecnicosActivos(): array
    {
        $sql = "SELECT run, nombre_completo, correo
                FROM usuario
                WHERE rol = 'Técnico' AND estado = 'Activo'
                ORDER BY nombre_completo ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function existeRunOCorreo(string $run, string $correo, ?string $excluirRun = null): bool
    {
        if ($excluirRun !== null) {
            $sql = 'SELECT COUNT(*) FROM usuario
                    WHERE (run = :run OR correo = :correo) AND run <> :excluir';
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':run'     => strtoupper(trim($run)),
                ':correo'  => strtolower(trim($correo)),
                ':excluir' => strtoupper(trim($excluirRun)),
            ]);
        } else {
            $sql = 'SELECT COUNT(*) FROM usuario WHERE run = :run OR correo = :correo';
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':run'    => strtoupper(trim($run)),
                ':correo' => strtolower(trim($correo)),
            ]);
        }
        return (int)$stmt->fetchColumn() > 0;
    }

    public function crear(string $run, string $nombre, string $correo, string $contrasenaPlana, string $rol): bool
    {
        $sql = 'INSERT INTO usuario (run, nombre_completo, correo, contrasena_hash, rol, estado)
                VALUES (:run, :nombre, :correo, :hash, :rol, :estado)';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':run'    => strtoupper(trim($run)),
            ':nombre' => trim($nombre),
            ':correo' => strtolower(trim($correo)),
            ':hash'   => password_hash($contrasenaPlana, PASSWORD_BCRYPT),
            ':rol'    => $rol,
            ':estado' => 'Activo',
        ]);
    }

    public function actualizar(string $run, string $nombre, string $correo, string $rol, ?string $nuevaContrasena = null): bool
    {
        if ($nuevaContrasena !== null && $nuevaContrasena !== '') {
            $sql = 'UPDATE usuario
                    SET nombre_completo = :nombre, correo = :correo, rol = :rol, contrasena_hash = :hash
                    WHERE run = :run';
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':nombre' => trim($nombre),
                ':correo' => strtolower(trim($correo)),
                ':rol'    => $rol,
                ':hash'   => password_hash($nuevaContrasena, PASSWORD_BCRYPT),
                ':run'    => strtoupper(trim($run)),
            ]);
        }

        $sql = 'UPDATE usuario
                SET nombre_completo = :nombre, correo = :correo, rol = :rol
                WHERE run = :run';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre' => trim($nombre),
            ':correo' => strtolower(trim($correo)),
            ':rol'    => $rol,
            ':run'    => strtoupper(trim($run)),
        ]);
    }

    public function cambiarEstado(string $run, string $nuevoEstado): bool
    {
        $sql = 'UPDATE usuario SET estado = :estado WHERE run = :run';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':estado' => $nuevoEstado,
            ':run'    => strtoupper(trim($run)),
        ]);
    }
}
