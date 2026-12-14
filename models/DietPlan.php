<?php

/**
 * Modelo de Plan de Alimentación - Dieta Semanal
 *
 * Representa la capa de acceso a datos para los planes de dieta semanal
 * asignados a los miembros del gimnasio.
 */

require_once __DIR__ . '/../config/database.php';

class DietPlan
{
    /** @var PDO */
    private $db;

    public function __construct()
    {
        $database = Database::getInstance();
        $this->db = $database->getConnection();
    }

    /**
     * Obtiene todos los planes de dieta con el nombre del miembro asociado
     *
     * @return array<int, array<string, mixed>> Lista de planes de dieta
     */
    public function getAll(): array
    {
        $sql = 'SELECT dp.*, m.name AS member_name
                FROM diet_plans dp
                INNER JOIN members m ON dp.member_id = m.id
                ORDER BY dp.created_at DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Obtiene un plan de dieta por ID con el nombre del miembro asociado
     *
     * @param int $id ID del plan de dieta
     * @return array<string, mixed>|false Datos del plan o false si no existe
     */
    public function getById(int $id)
    {
        $sql = 'SELECT dp.*, m.name AS member_name
                FROM diet_plans dp
                INNER JOIN members m ON dp.member_id = m.id
                WHERE dp.id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    /**
     * Crea un nuevo plan de dieta semanal en la base de datos
     *
     * @param array<string, mixed> $data Datos del plan de dieta
     * @return int ID del plan creado
     */
    public function create(array $data): int
    {
        $sql = 'INSERT INTO diet_plans (
                    member_id, name, goal, daily_calories,
                    monday_menu, tuesday_menu, wednesday_menu, thursday_menu,
                    friday_menu, saturday_menu, sunday_menu, notes, status
                ) VALUES (
                    :member_id, :name, :goal, :daily_calories,
                    :monday_menu, :tuesday_menu, :wednesday_menu, :thursday_menu,
                    :friday_menu, :saturday_menu, :sunday_menu, :notes, :status
                )';
        $stmt = $this->db->prepare($sql);
        $notes = trim((string) ($data['notes'] ?? ''));

        $stmt->execute([
            'member_id' => (int) $data['member_id'],
            'name' => trim((string) $data['name']),
            'goal' => trim((string) $data['goal']),
            'daily_calories' => (int) $data['daily_calories'],
            'monday_menu' => trim((string) $data['monday_menu']),
            'tuesday_menu' => trim((string) $data['tuesday_menu']),
            'wednesday_menu' => trim((string) $data['wednesday_menu']),
            'thursday_menu' => trim((string) $data['thursday_menu']),
            'friday_menu' => trim((string) $data['friday_menu']),
            'saturday_menu' => trim((string) $data['saturday_menu']),
            'sunday_menu' => trim((string) $data['sunday_menu']),
            'notes' => $notes !== '' ? $notes : null,
            'status' => isset($data['status']) && $data['status'] !== ''
                ? (string) $data['status']
                : 'active',
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Actualiza un plan de dieta existente en la base de datos
     *
     * @param int $id ID del plan de dieta
     * @param array<string, mixed> $data Datos actualizados
     * @return bool True si se actualizó correctamente
     */
    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE diet_plans
                SET member_id = :member_id,
                    name = :name,
                    goal = :goal,
                    daily_calories = :daily_calories,
                    monday_menu = :monday_menu,
                    tuesday_menu = :tuesday_menu,
                    wednesday_menu = :wednesday_menu,
                    thursday_menu = :thursday_menu,
                    friday_menu = :friday_menu,
                    saturday_menu = :saturday_menu,
                    sunday_menu = :sunday_menu,
                    notes = :notes,
                    status = :status
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        $notes = trim((string) ($data['notes'] ?? ''));

        return $stmt->execute([
            'id' => $id,
            'member_id' => (int) $data['member_id'],
            'name' => trim((string) $data['name']),
            'goal' => trim((string) $data['goal']),
            'daily_calories' => (int) $data['daily_calories'],
            'monday_menu' => trim((string) $data['monday_menu']),
            'tuesday_menu' => trim((string) $data['tuesday_menu']),
            'wednesday_menu' => trim((string) $data['wednesday_menu']),
            'thursday_menu' => trim((string) $data['thursday_menu']),
            'friday_menu' => trim((string) $data['friday_menu']),
            'saturday_menu' => trim((string) $data['saturday_menu']),
            'sunday_menu' => trim((string) $data['sunday_menu']),
            'notes' => $notes !== '' ? $notes : null,
            'status' => (string) ($data['status'] ?? 'active'),
        ]);
    }

    /**
     * Elimina un plan de dieta de la base de datos
     *
     * @param int $id ID del plan de dieta
     * @return bool True si se eliminó correctamente
     */
    public function delete(int $id): bool
    {
        $sql = 'DELETE FROM diet_plans WHERE id = :id';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute(['id' => $id]);
    }
}
