<?php

/**
 * Configuración de Base de Datos
 *
 * Este archivo maneja la conexión al servidor de base de datos PostgreSQL.
 * Demuestra la parte SERVIDOR de la arquitectura Cliente-Servidor.
 */

class Database
{
    private static ?Database $instance = null;
    private PDO $connection;

    // Valores por defecto cuando no se definen variables de entorno
    private const DEFAULT_HOST = 'localhost';
    private const DEFAULT_PORT = '5432';
    private const DEFAULT_NAME = 'gimnasio_db';
    private const DEFAULT_USER = 'postgres';
    private const DEFAULT_PASS = '';

    /**
     * Constructor privado para implementar patrón Singleton
     * Solo permite una conexión a la base de datos
     */
    private function __construct()
    {
        $host = $this->readEnv('DB_HOST', self::DEFAULT_HOST);
        $port = $this->readEnv('DB_PORT', self::DEFAULT_PORT);
        $name = $this->readEnv('DB_NAME', self::DEFAULT_NAME);
        $user = $this->readEnv('DB_USER', self::DEFAULT_USER);
        $envPass = getenv('DB_PASS');
        $dbPass = $envPass !== false ? $envPass : self::DEFAULT_PASS;

        try {
            $dsn = "pgsql:host={$host};port={$port};dbname={$name}";
            $this->connection = new PDO($dsn, $user, $dbPass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            die('Error de conexión al servidor de base de datos: ' . $e->getMessage());
        }
    }

    /**
     * Lee una variable de entorno o retorna un valor por defecto
     *
     * @param string $key Nombre de la variable de entorno
     * @param string $default Valor por defecto si no está definida o está vacía
     * @return string
     */
    private function readEnv(string $key, string $default): string
    {
        $value = getenv($key);
        if ($value === false || $value === '') {
            return $default;
        }
        return $value;
    }

    /**
     * Obtiene la instancia única de la conexión (Singleton)
     *
     * @return Database Instancia de la conexión
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Obtiene la conexión PDO
     *
     * @return PDO Conexión a la base de datos
     */
    public function getConnection(): PDO
    {
        return $this->connection;
    }

    /**
     * Previene la clonación de la instancia
     */
    private function __clone()
    {
    }

    /**
     * Previene la deserialización de la instancia
     *
     * @throws Exception
     */
    public function __wakeup(): void
    {
        throw new Exception('Cannot unserialize singleton');
    }
}
