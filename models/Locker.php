<?php

/**
 * Modelo de Casillero
 *
 * Representa la capa de acceso a datos para los casilleros del gimnasio.
 * Se ejecuta en el SERVIDOR y se comunica con la base de datos mediante
 * sentencias preparadas PDO.
 */

require_once __DIR__ . '/../config/database.php';

class Locker
{
    private PDO $db;

    public function __construct()
    {
        $database = Database::getInstance();
        $this->db = $database->getConnection();
    }

    /**
     * Obtiene todos los casilleros junto con el nombre del miembro asignado.
     *
     * @return array<int, array<string, mixed>> Lista de casilleros
     */
    public function getAll(): array
    {
        $sql = 'SELECT l.*, m.name AS member_name
                FROM lockers l
                LEFT JOIN members m ON l.member_id = m.id
                ORDER BY l.created_at DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Obtiene un casillero por su identificador.
     *
     * @param int $id ID del casillero
     * @return array<string, mixed>|false Datos del casillero o false si no existe
     */
    public function getById(int $id)
    {
        $sql = 'SELECT l.*, m.name AS member_name
                FROM lockers l
                LEFT JOIN members m ON l.member_id = m.id
                WHERE l.id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();

        return is_array($result) ? $result : false;
    }

    /**
     * Crea un nuevo casillero en la base de datos.
     *
     * @param array<string, mixed> $data Datos del casillero
     * @return int ID del casillero creado
     */
    public function create(array $data): int
    {
        $sql = 'INSERT INTO lockers (locker_number, size, location, member_id, assigned_date, status, notes)
                VALUES (:locker_number, :size, :location, :member_id, :assigned_date, :status, :notes)';
        $stmt = $this->db->prepare($sql);

        $memberId = isset($data['member_id']) && trim((string) $data['member_id']) !== ''
            ? (int) $data['member_id']
            : null;
        $assignedDate = isset($data['assigned_date']) && trim((string) $data['assigned_date']) !== ''
            ? trim((string) $data['assigned_date'])
            : null;
        $notes = isset($data['notes']) && trim((string) $data['notes']) !== ''
            ? trim((string) $data['notes'])
            : null;

        $stmt->execute([
            'locker_number' => trim((string) $data['locker_number']),
            'size' => (string) $data['size'],
            'location' => trim((string) $data['location']),
            'member_id' => $memberId,
            'assigned_date' => $assignedDate,
            'status' => isset($data['status']) ? (string) $data['status'] : 'available',
            'notes' => $notes,
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Actualiza un casillero existente en la base de datos.
     *
     * @param int $id ID del casillero
     * @param array<string, mixed> $data Datos actualizados
     * @return bool True si se actualizó correctamente
     */
    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE lockers
                SET locker_number = :locker_number,
                    size = :size,
                    location = :location,
                    member_id = :member_id,
                    assigned_date = :assigned_date,
                    status = :status,
                    notes = :notes
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);

        $memberId = isset($data['member_id']) && trim((string) $data['member_id']) !== ''
            ? (int) $data['member_id']
            : null;
        $assignedDate = isset($data['assigned_date']) && trim((string) $data['assigned_date']) !== ''
            ? trim((string) $data['assigned_date'])
            : null;
        $notes = isset($data['notes']) && trim((string) $data['notes']) !== ''
            ? trim((string) $data['notes'])
            : null;

        return $stmt->execute([
            'id' => $id,
            'locker_number' => trim((string) $data['locker_number']),
            'size' => (string) $data['size'],
            'location' => trim((string) $data['location']),
            'member_id' => $memberId,
            'assigned_date' => $assignedDate,
            'status' => isset($data['status']) ? (string) $data['status'] : 'available',
            'notes' => $notes,
        ]);
    }

    /**
     * Elimina un casillero de la base de datos.
     *
     * @param int $id ID del casillero
     * @return bool True si se eliminó correctamente
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM lockers WHERE id = :id');

        return $stmt->execute(['id' => $id]);
    }

    /**
     * Verifica si ya existe un casillero con el mismo número.
     *
     * @param string $lockerNumber Número de casillero a verificar
     * @param int|null $excludeId ID a excluir de la verificación (para edición)
     * @return bool True si el número ya existe
     */
    public function lockerNumberExists(string $lockerNumber, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM lockers WHERE locker_number = :locker_number';
        $params = ['locker_number' => trim($lockerNumber)];

        if ($excludeId !== null) {
            $sql .= ' AND id != :exclude_id';
            $params['exclude_id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }
}
