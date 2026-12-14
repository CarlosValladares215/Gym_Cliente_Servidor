<?php

/**
 * Modelo de Servicio
 *
 * Representa la capa de acceso a datos para los servicios del gimnasio.
 * Se ejecuta en el SERVIDOR y se comunica con la base de datos mediante
 * sentencias preparadas PDO.
 */

require_once __DIR__ . '/../config/database.php';

class Service
{
    private PDO $db;

    public function __construct()
    {
        $database = Database::getInstance();
        $this->db = $database->getConnection();
    }

    /**
     * Obtiene todos los servicios ordenados por fecha de creación descendente.
     *
     * @return array<int, array<string, mixed>> Lista de servicios
     */
    public function getAll(): array
    {
        $stmt = $this->db->prepare('SELECT * FROM services ORDER BY created_at DESC');
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Obtiene un servicio por su identificador.
     *
     * @param int $id ID del servicio
     * @return array<string, mixed>|false Datos del servicio o false si no existe
     */
    public function getById(int $id)
    {
        $stmt = $this->db->prepare('SELECT * FROM services WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();

        return is_array($result) ? $result : false;
    }

    /**
     * Crea un nuevo servicio en la base de datos.
     *
     * @param array<string, mixed> $data Datos del servicio
     * @return int ID del servicio creado
     */
    public function create(array $data): int
    {
        $sql = 'INSERT INTO services (name, category, price, duration_minutes, description, status)
                VALUES (:name, :category, :price, :duration_minutes, :description, :status)';
        $stmt = $this->db->prepare($sql);
        $description = isset($data['description']) && trim((string) $data['description']) !== ''
            ? trim((string) $data['description'])
            : null;

        $stmt->execute([
            'name' => trim((string) $data['name']),
            'category' => trim((string) $data['category']),
            'price' => (float) $data['price'],
            'duration_minutes' => (int) $data['duration_minutes'],
            'description' => $description,
            'status' => isset($data['status']) ? (string) $data['status'] : 'active',
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Actualiza un servicio existente en la base de datos.
     *
     * @param int $id ID del servicio
     * @param array<string, mixed> $data Datos actualizados
     * @return bool True si se actualizó correctamente
     */
    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE services
                SET name = :name,
                    category = :category,
                    price = :price,
                    duration_minutes = :duration_minutes,
                    description = :description,
                    status = :status
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        $description = isset($data['description']) && trim((string) $data['description']) !== ''
            ? trim((string) $data['description'])
            : null;

        return $stmt->execute([
            'id' => $id,
            'name' => trim((string) $data['name']),
            'category' => trim((string) $data['category']),
            'price' => (float) $data['price'],
            'duration_minutes' => (int) $data['duration_minutes'],
            'description' => $description,
            'status' => isset($data['status']) ? (string) $data['status'] : 'active',
        ]);
    }

    /**
     * Elimina un servicio de la base de datos.
     *
     * @param int $id ID del servicio
     * @return bool True si se eliminó correctamente
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM services WHERE id = :id');

        return $stmt->execute(['id' => $id]);
    }

    /**
     * Verifica si ya existe un servicio con el mismo nombre.
     *
     * @param string $name Nombre del servicio
     * @param int|null $excludeId ID a excluir de la verificación (para edición)
     * @return bool True si el nombre ya existe
     */
    public function nameExists(string $name, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM services WHERE name = :name';
        $params = ['name' => trim($name)];

        if ($excludeId !== null) {
            $sql .= ' AND id != :exclude_id';
            $params['exclude_id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }
}
