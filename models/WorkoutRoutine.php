<?php

/**
 * Modelo de Rutinas de Ejercicios
 *
 * Representa la capa de acceso a datos para las rutinas de ejercicios
 * asignadas a los miembros del gimnasio.
 */

require_once __DIR__ . '/../config/database.php';

class WorkoutRoutine
{
    /** @var PDO */
    private $db;

    public function __construct()
    {
        $database = Database::getInstance();
        $this->db = $database->getConnection();
    }

    /**
     * Obtiene todas las rutinas con el nombre del miembro asociado
     *
     * @return array<int, array<string, mixed>> Lista de rutinas
     */
    public function getAll(): array
    {
        $sql = 'SELECT wr.*, m.name AS member_name
                FROM workout_routines wr
                INNER JOIN members m ON wr.member_id = m.id
                ORDER BY wr.created_at DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Obtiene una rutina por ID incluyendo el nombre del miembro
     *
     * @param int $id ID de la rutina
     * @return array<string, mixed>|false Datos de la rutina o false si no existe
     */
    public function getById(int $id)
    {
        $sql = 'SELECT wr.*, m.name AS member_name
                FROM workout_routines wr
                INNER JOIN members m ON wr.member_id = m.id
                WHERE wr.id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    /**
     * Crea una nueva rutina de ejercicios en la base de datos
     *
     * @param array<string, mixed> $data Datos de la rutina
     * @return int ID de la rutina creada
     */
    public function create(array $data): int
    {
        $sql = 'INSERT INTO workout_routines
                    (member_id, name, goal, difficulty, days_per_week, exercises, status)
                VALUES
                    (:member_id, :name, :goal, :difficulty, :days_per_week, :exercises, :status)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'member_id' => (int) $data['member_id'],
            'name' => trim((string) $data['name']),
            'goal' => trim((string) $data['goal']),
            'difficulty' => (string) $data['difficulty'],
            'days_per_week' => (int) $data['days_per_week'],
            'exercises' => trim((string) $data['exercises']),
            'status' => isset($data['status']) && $data['status'] !== ''
                ? (string) $data['status']
                : 'active',
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Actualiza una rutina existente en la base de datos
     *
     * @param int $id ID de la rutina
     * @param array<string, mixed> $data Datos actualizados
     * @return bool True si se actualizó correctamente
     */
    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE workout_routines
                SET member_id = :member_id,
                    name = :name,
                    goal = :goal,
                    difficulty = :difficulty,
                    days_per_week = :days_per_week,
                    exercises = :exercises,
                    status = :status
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'member_id' => (int) $data['member_id'],
            'name' => trim((string) $data['name']),
            'goal' => trim((string) $data['goal']),
            'difficulty' => (string) $data['difficulty'],
            'days_per_week' => (int) $data['days_per_week'],
            'exercises' => trim((string) $data['exercises']),
            'status' => (string) ($data['status'] ?? 'active'),
        ]);
    }

    /**
     * Elimina una rutina de la base de datos
     *
     * @param int $id ID de la rutina
     * @return bool True si se eliminó correctamente
     */
    public function delete(int $id): bool
    {
        $sql = 'DELETE FROM workout_routines WHERE id = :id';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute(['id' => $id]);
    }
}
