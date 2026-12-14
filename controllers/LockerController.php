<?php

/**
 * Controlador de Casilleros
 *
 * Maneja las peticiones HTTP del CLIENTE para el módulo de casilleros
 * y coordina la comunicación entre la VISTA y el MODELO.
 */

require_once __DIR__ . '/../models/Locker.php';
require_once __DIR__ . '/../models/Member.php';

class LockerController
{
    private const ALLOWED_SIZES = ['small', 'medium', 'large'];
    private const ALLOWED_STATUSES = ['available', 'occupied', 'maintenance'];

    private Locker $lockerModel;
    private Member $memberModel;

    public function __construct()
    {
        $this->lockerModel = new Locker();
        $this->memberModel = new Member();
    }

    /**
     * Lista todos los casilleros registrados.
     *
     * @return void
     */
    public function index(): void
    {
        $lockers = $this->lockerModel->getAll();
        require_once __DIR__ . '/../views/lockers/index.php';
    }

    /**
     * Muestra el formulario para crear un nuevo casillero.
     *
     * @return void
     */
    public function create(): void
    {
        $errors = [];
        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/lockers/create.php';
    }

    /**
     * Procesa la creación de un nuevo casillero.
     *
     * @return void
     */
    public function store(): void
    {
        $errors = $this->validate($_POST);

        if (empty($errors)) {
            $this->lockerModel->create($_POST);
            header('Location: /index.php?controller=locker&action=index&success=created');
            exit;
        }

        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/lockers/create.php';
    }

    /**
     * Muestra el formulario de edición para un casillero existente.
     *
     * @return void
     */
    public function edit(): void
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($id <= 0) {
            header('Location: /index.php?controller=locker&action=index&error=not_found');
            exit;
        }

        $locker = $this->lockerModel->getById($id);

        if ($locker === false) {
            header('Location: /index.php?controller=locker&action=index&error=not_found');
            exit;
        }

        $errors = [];
        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/lockers/edit.php';
    }

    /**
     * Procesa la actualización de un casillero existente.
     *
     * @return void
     */
    public function update(): void
    {
        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

        if ($id <= 0) {
            header('Location: /index.php?controller=locker&action=index&error=not_found');
            exit;
        }

        $existing = $this->lockerModel->getById($id);

        if ($existing === false) {
            header('Location: /index.php?controller=locker&action=index&error=not_found');
            exit;
        }

        $errors = $this->validate($_POST, $id);

        if (empty($errors)) {
            $this->lockerModel->update($id, $_POST);
            header('Location: /index.php?controller=locker&action=index&success=updated');
            exit;
        }

        $locker = array_merge($existing, $_POST);
        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/lockers/edit.php';
    }

    /**
     * Elimina un casillero por ID.
     *
     * @return void
     */
    public function delete(): void
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($id > 0) {
            $this->lockerModel->delete($id);
            header('Location: /index.php?controller=locker&action=index&success=deleted');
        } else {
            header('Location: /index.php?controller=locker&action=index&error=delete_failed');
        }
        exit;
    }

    /**
     * Valida en el servidor los datos recibidos del formulario de casilleros.
     *
     * @param array<string, mixed> $data Datos del formulario
     * @param int|null $excludeId ID a excluir en validación de unicidad
     * @return array<string, string> Errores de validación por campo
     */
    private function validate(array $data, ?int $excludeId = null): array
    {
        $errors = [];

        $lockerNumber = isset($data['locker_number']) ? trim((string) $data['locker_number']) : '';
        if ($lockerNumber === '') {
            $errors['locker_number'] = 'El número de casillero es requerido';
        } elseif ($this->lockerModel->lockerNumberExists($lockerNumber, $excludeId)) {
            $errors['locker_number'] = 'Ya existe un casillero con este número';
        }

        $size = isset($data['size']) ? (string) $data['size'] : '';
        if (!in_array($size, self::ALLOWED_SIZES, true)) {
            $errors['size'] = 'El tamaño seleccionado no es válido';
        }

        $location = isset($data['location']) ? trim((string) $data['location']) : '';
        if ($location === '') {
            $errors['location'] = 'La ubicación es requerida';
        }

        $memberIdRaw = isset($data['member_id']) ? trim((string) $data['member_id']) : '';
        if ($memberIdRaw !== '') {
            $memberIdInt = filter_var($memberIdRaw, FILTER_VALIDATE_INT);
            if ($memberIdInt === false || $memberIdInt <= 0) {
                $errors['member_id'] = 'El miembro seleccionado no es válido';
            }
        }

        $assignedDate = isset($data['assigned_date']) ? trim((string) $data['assigned_date']) : '';
        if ($assignedDate !== '') {
            $parsedDate = DateTime::createFromFormat('Y-m-d', $assignedDate);
            if ($parsedDate === false || $parsedDate->format('Y-m-d') !== $assignedDate) {
                $errors['assigned_date'] = 'La fecha de asignación debe tener el formato YYYY-MM-DD';
            }
        }

        $status = isset($data['status']) ? (string) $data['status'] : 'available';
        if (!in_array($status, self::ALLOWED_STATUSES, true)) {
            $errors['status'] = 'El estado seleccionado no es válido';
        }

        return $errors;
    }
}
