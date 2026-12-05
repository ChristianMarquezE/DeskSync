<?php
declare(strict_types=1);

class Conexion
{
    private static ?PDO $instancia = null;

    private function __construct()
    {
    }

    public static function obtenerConexion(): PDO
    {
        if (self::$instancia === null) {
            $host = '127.0.0.1';
            $db   = 'desksync_db';
            $user = 'root';
            $pass = '';
            $charset = 'utf8mb4';

            $dsn = "mysql:host={$host};dbname={$db};charset={$charset}";
            $opciones = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$instancia = new PDO($dsn, $user, $pass, $opciones);
            } catch (PDOException $e) {
                error_log('Error de conexión BD DeskSync: ' . $e->getMessage());
                http_response_code(500);
                exit('Error interno de conexión con el servicio de datos.');
            }
        }

        return self::$instancia;
    }
}
