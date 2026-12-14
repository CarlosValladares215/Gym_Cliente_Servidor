<?php

/**
 * Modelo de Registro de Accesos
 *
 * Representa la capa de acceso a datos para los registros de entrada y salida
 * de los miembros del gimnasio.
 */

require_once __DIR__ . '/../config/database.php';

class AccessLog
{
    /** @var PDO */
    private $db;

    public function __construct()
    {
        $database = Database::getInstance();
        $this->db = $database->getConnection();
    }

    /**
     * Obtiene todos los registros de acceso junto con los datos del miembro.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $sql = 'SELECT a.*, m.name AS member_name, m.status AS member_status
                FROM access_logs a
                INNER JOIN members m ON a.member_id = m.id
                ORDER BY a.entry_time DESC, a.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Obtiene un registro de acceso por su ID.
     *
     * @param int $id ID del registro de acceso
     * @return array<string, mixed>|false
     */
    public function getById(int $id)
    {
        $sql = 'SELECT a.*, m.name AS member_name, m.status AS member_status
                FROM access_logs a
                INNER JOIN members m ON a.member_id = m.id
                WHERE a.id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    /**
     * Crea un nuevo registro de acceso.
     *
     * @param array<string, mixed> $data Datos del registro de acceso
     * @return int ID del registro creado
     */
    public function create(array $data): int
    {
        $sql = 'INSERT INTO access_logs (
                    member_id, entry_time, exit_time, access_zone, access_status, notes
                ) VALUES (
                    :member_id, :entry_time, :exit_time, :access_zone, :access_status, :notes
                )';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'member_id' => (int) $data['member_id'],
            'entry_time' => $this->normalizeTimestamp((string) $data['entry_time']),
            'exit_time' => $this->normalizeNullableTimestamp($data['exit_time'] ?? null),
            'access_zone' => trim((string) $data['access_zone']),
            'access_status' => (string) $data['access_status'],
            'notes' => $this->normalizeNullableString($data['notes'] ?? null),
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Actualiza un registro de acceso existente.
     *
     * @param int $id ID del registro de acceso
     * @param array<string, mixed> $data Datos actualizados
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE access_logs
                SET member_id = :member_id,
                    entry_time = :entry_time,
                    exit_time = :exit_time,
                    access_zone = :access_zone,
                    access_status = :access_status,
                    notes = :notes
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'member_id' => (int) $data['member_id'],
            'entry_time' => $this->normalizeTimestamp((string) $data['entry_time']),
            'exit_time' => $this->normalizeNullableTimestamp($data['exit_time'] ?? null),
            'access_zone' => trim((string) $data['access_zone']),
            'access_status' => (string) $data['access_status'],
            'notes' => $this->normalizeNullableString($data['notes'] ?? null),
        ]);
    }

    /**
     * Registra la hora de salida actual para un acceso activo.
     *
     * @param int $id ID del registro de acceso
     * @return bool
     */
    public function checkout(int $id): bool
    {
        $sql = 'UPDATE access_logs
                SET exit_time = CURRENT_TIMESTAMP
                WHERE id = :id AND exit_time IS NULL';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute(['id' => $id]);
    }

    /**
     * Elimina un registro de acceso.
     *
     * @param int $id ID del registro de acceso
     * @return bool
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM access_logs WHERE id = :id');

        return $stmt->execute(['id' => $id]);
    }

    /**
     * Normaliza una marca de tiempo recibida desde un campo datetime-local.
     *
     * @param string $value Fecha y hora recibida
     * @return string
     */
    private function normalizeTimestamp(string $value): string
    {
        return str_replace('T', ' ', trim($value));
    }

    /**
     * Normaliza una marca de tiempo opcional.
     *
     * @param mixed $value Fecha y hora opcional
     * @return string|null
     */
    private function normalizeNullableTimestamp($value): ?string
    {
        $trimmed = trim((string) $value);
        if ($trimmed === '') {
            return null;
        }

        return str_replace('T', ' ', $trimmed);
    }

    /**
     * Normaliza una cadena opcional, devolviendo null si está vacía.
     *
     * @param mixed $value Cadena opcional
     * @return string|null
     */
    private function normalizeNullableString($value): ?string
    {
        $trimmed = trim((string) $value);

        return $trimmed === '' ? null : $trimmed;
    }
}
