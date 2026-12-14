<?php

/**
 * Controlador de Alimentación - Dieta Semanal
 *
 * Maneja las peticiones HTTP del cliente para el módulo de dietas semanales
 * y coordina los modelos DietPlan y Member con las vistas.
 */

require_once __DIR__ . '/../models/DietPlan.php';
require_once __DIR__ . '/../models/Member.php';

class DietController
{
    /** @var DietPlan */
    private $dietModel;

    /** @var Member */
    private $memberModel;

    /** @var array<int, string> */
    private const ALLOWED_STATUSES = ['active', 'inactive'];

    /** @var array<string, string> */
    private const DAY_FIELDS = [
        'monday_menu' => 'Lunes',
        'tuesday_menu' => 'Martes',
        'wednesday_menu' => 'Miércoles',
        'thursday_menu' => 'Jueves',
        'friday_menu' => 'Viernes',
        'saturday_menu' => 'Sábado',
        'sunday_menu' => 'Domingo',
    ];

    public function __construct()
    {
        $this->dietModel = new DietPlan();
        $this->memberModel = new Member();
    }

    /**
     * Lista todos los planes de dieta semanal
     *
     * @return void
     */
    public function index(): void
    {
        $diets = $this->dietModel->getAll();
        require_once __DIR__ . '/../views/diets/index.php';
    }

    /**
     * Muestra el detalle semanal (7 días) de un plan de dieta
     *
     * @return void
     */
    public function show(): void
    {
        $id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($id <= 0) {
            header('Location: /index.php?controller=diet&action=index&error=not_found');
            exit;
        }

        $diet = $this->dietModel->getById($id);

        if (!$diet) {
            header('Location: /index.php?controller=diet&action=index&error=not_found');
            exit;
        }

        require_once __DIR__ . '/../views/diets/show.php';
    }

    /**
     * Muestra el formulario de creación de un plan de dieta semanal
     *
     * @return void
     */
    public function create(): void
    {
        $errors = [];
        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/diets/create.php';
    }

    /**
     * Procesa el guardado de un nuevo plan de dieta semanal
     *
     * @return void
     */
    public function store(): void
    {
        $errors = $this->validate($_POST, false);

        if (empty($errors)) {
            $this->dietModel->create($_POST);
            header('Location: /index.php?controller=diet&action=index&success=created');
            exit;
        }

        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/diets/create.php';
    }

    /**
     * Muestra el formulario de edición de un plan de dieta existente
     *
     * @return void
     */
    public function edit(): void
    {
        $id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($id <= 0) {
            header('Location: /index.php?controller=diet&action=index&error=not_found');
            exit;
        }

        $diet = $this->dietModel->getById($id);

        if (!$diet) {
            header('Location: /index.php?controller=diet&action=index&error=not_found');
            exit;
        }

        $errors = [];
        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/diets/edit.php';
    }

    /**
     * Procesa la actualización de un plan de dieta existente
     *
     * @return void
     */
    public function update(): void
    {
        $id = isset($_POST['id']) && is_numeric($_POST['id']) ? (int) $_POST['id'] : 0;

        if ($id <= 0) {
            header('Location: /index.php?controller=diet&action=index&error=not_found');
            exit;
        }

        $existingDiet = $this->dietModel->getById($id);

        if (!$existingDiet) {
            header('Location: /index.php?controller=diet&action=index&error=not_found');
            exit;
        }

        $errors = $this->validate($_POST, true);

        if (empty($errors)) {
            $this->dietModel->update($id, $_POST);
            header('Location: /index.php?controller=diet&action=index&success=updated');
            exit;
        }

        $diet = array_merge($existingDiet, $_POST);
        $diet['id'] = $id;
        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/diets/edit.php';
    }

    /**
     * Elimina un plan de dieta por ID
     *
     * @return void
     */
    public function delete(): void
    {
        $id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($id > 0) {
            $this->dietModel->delete($id);
            header('Location: /index.php?controller=diet&action=index&success=deleted');
        } else {
            header('Location: /index.php?controller=diet&action=index&error=delete_failed');
        }
        exit;
    }

    /**
     * Valida en el servidor los datos de un plan de dieta semanal
     *
     * @param array<string, mixed> $data Datos del formulario
     * @param bool $requireStatus Indica si el estado es obligatorio
     * @return array<string, string> Mapa de errores por campo
     */
    private function validate(array $data, bool $requireStatus = false): array
    {
        $errors = [];

        $memberId = isset($data['member_id']) ? filter_var($data['member_id'], FILTER_VALIDATE_INT) : false;
        if ($memberId === false || $memberId <= 0) {
            $errors['member_id'] = 'Debe seleccionar un miembro válido';
        } elseif (!$this->memberModel->getById($memberId)) {
            $errors['member_id'] = 'El miembro seleccionado no existe';
        }

        $name = trim((string) ($data['name'] ?? ''));
        if ($name === '') {
            $errors['name'] = 'El nombre del plan de dieta es requerido';
        } elseif (strlen($name) > 150) {
            $errors['name'] = 'El nombre no puede superar los 150 caracteres';
        }

        $goal = trim((string) ($data['goal'] ?? ''));
        if ($goal === '') {
            $errors['goal'] = 'El objetivo nutricional es requerido';
        } elseif (strlen($goal) > 150) {
            $errors['goal'] = 'El objetivo no puede superar los 150 caracteres';
        }

        $calories = isset($data['daily_calories'])
            ? filter_var($data['daily_calories'], FILTER_VALIDATE_INT)
            : false;
        if ($calories === false || $calories <= 0) {
            $errors['daily_calories'] = 'Las calorías diarias deben ser un número entero mayor a 0';
        }

        foreach (self::DAY_FIELDS as $field => $dayLabel) {
            $menu = trim((string) ($data[$field] ?? ''));
            if ($menu === '') {
                $errors[$field] = 'El menú de ' . $dayLabel . ' es requerido';
            }
        }

        $status = (string) ($data['status'] ?? '');
        if ($requireStatus || $status !== '') {
            if (!in_array($status, self::ALLOWED_STATUSES, true)) {
                $errors['status'] = 'El estado seleccionado no es válido';
            }
        }

        return $errors;
    }
}
