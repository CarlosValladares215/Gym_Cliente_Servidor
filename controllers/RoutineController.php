<?php

/**
 * Controlador de Rutinas de Ejercicios
 *
 * Maneja las peticiones HTTP del cliente para el módulo de rutinas
 * y coordina los modelos WorkoutRoutine y Member con las vistas.
 */

require_once __DIR__ . '/../models/WorkoutRoutine.php';
require_once __DIR__ . '/../models/Member.php';

class RoutineController
{
    /** @var WorkoutRoutine */
    private $routineModel;

    /** @var Member */
    private $memberModel;

    /** @var array<int, string> */
    private const ALLOWED_DIFFICULTIES = ['beginner', 'intermediate', 'advanced'];

    /** @var array<int, string> */
    private const ALLOWED_STATUSES = ['active', 'completed', 'paused'];

    public function __construct()
    {
        $this->routineModel = new WorkoutRoutine();
        $this->memberModel = new Member();
    }

    /**
     * Lista todas las rutinas de ejercicios
     *
     * @return void
     */
    public function index(): void
    {
        $routines = $this->routineModel->getAll();
        require_once __DIR__ . '/../views/routines/index.php';
    }

    /**
     * Muestra el formulario de creación de una rutina
     *
     * @return void
     */
    public function create(): void
    {
        $errors = [];
        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/routines/create.php';
    }

    /**
     * Procesa el guardado de una nueva rutina
     *
     * @return void
     */
    public function store(): void
    {
        $errors = $this->validate($_POST, false);

        if (empty($errors)) {
            $this->routineModel->create($_POST);
            header('Location: /index.php?controller=routine&action=index&success=created');
            exit;
        }

        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/routines/create.php';
    }

    /**
     * Muestra el formulario de edición de una rutina existente
     *
     * @return void
     */
    public function edit(): void
    {
        $id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($id <= 0) {
            header('Location: /index.php?controller=routine&action=index&error=not_found');
            exit;
        }

        $routine = $this->routineModel->getById($id);

        if (!$routine) {
            header('Location: /index.php?controller=routine&action=index&error=not_found');
            exit;
        }

        $errors = [];
        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/routines/edit.php';
    }

    /**
     * Procesa la actualización de una rutina existente
     *
     * @return void
     */
    public function update(): void
    {
        $id = isset($_POST['id']) && is_numeric($_POST['id']) ? (int) $_POST['id'] : 0;

        if ($id <= 0) {
            header('Location: /index.php?controller=routine&action=index&error=not_found');
            exit;
        }

        $existingRoutine = $this->routineModel->getById($id);

        if (!$existingRoutine) {
            header('Location: /index.php?controller=routine&action=index&error=not_found');
            exit;
        }

        $errors = $this->validate($_POST, true);

        if (empty($errors)) {
            $this->routineModel->update($id, $_POST);
            header('Location: /index.php?controller=routine&action=index&success=updated');
            exit;
        }

        $routine = array_merge($existingRoutine, $_POST);
        $routine['id'] = $id;
        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/routines/edit.php';
    }

    /**
     * Elimina una rutina por ID
     *
     * @return void
     */
    public function delete(): void
    {
        $id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($id > 0) {
            $this->routineModel->delete($id);
            header('Location: /index.php?controller=routine&action=index&success=deleted');
        } else {
            header('Location: /index.php?controller=routine&action=index&error=delete_failed');
        }
        exit;
    }

    /**
     * Valida en el servidor los datos de una rutina de ejercicios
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
            $errors['name'] = 'El nombre de la rutina es requerido';
        } elseif (strlen($name) > 150) {
            $errors['name'] = 'El nombre no puede superar los 150 caracteres';
        }

        $goal = trim((string) ($data['goal'] ?? ''));
        if ($goal === '') {
            $errors['goal'] = 'El objetivo de la rutina es requerido';
        } elseif (strlen($goal) > 150) {
            $errors['goal'] = 'El objetivo no puede superar los 150 caracteres';
        }

        $difficulty = (string) ($data['difficulty'] ?? '');
        if (!in_array($difficulty, self::ALLOWED_DIFFICULTIES, true)) {
            $errors['difficulty'] = 'La dificultad seleccionada no es válida';
        }

        $daysPerWeek = isset($data['days_per_week'])
            ? filter_var($data['days_per_week'], FILTER_VALIDATE_INT)
            : false;
        if ($daysPerWeek === false || $daysPerWeek < 1 || $daysPerWeek > 7) {
            $errors['days_per_week'] = 'Los días por semana deben ser un número entre 1 y 7';
        }

        $exercises = trim((string) ($data['exercises'] ?? ''));
        if ($exercises === '') {
            $errors['exercises'] = 'La lista de ejercicios es requerida';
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
