<?php

/**
 * Controlador de Servicios
 *
 * Maneja las peticiones HTTP del CLIENTE para el módulo de servicios
 * y coordina la comunicación entre la VISTA y el MODELO.
 */

require_once __DIR__ . '/../models/Service.php';

class ServiceController
{
    private const ALLOWED_STATUSES = ['active', 'inactive'];

    private Service $serviceModel;

    public function __construct()
    {
        $this->serviceModel = new Service();
    }

    /**
     * Lista todos los servicios registrados.
     *
     * @return void
     */
    public function index(): void
    {
        $services = $this->serviceModel->getAll();
        require_once __DIR__ . '/../views/services/index.php';
    }

    /**
     * Muestra el formulario para crear un nuevo servicio.
     *
     * @return void
     */
    public function create(): void
    {
        $errors = [];
        require_once __DIR__ . '/../views/services/create.php';
    }

    /**
     * Procesa la creación de un nuevo servicio.
     *
     * @return void
     */
    public function store(): void
    {
        $errors = $this->validate($_POST);

        if (empty($errors)) {
            $this->serviceModel->create($_POST);
            header('Location: /index.php?controller=service&action=index&success=created');
            exit;
        }

        require_once __DIR__ . '/../views/services/create.php';
    }

    /**
     * Muestra el formulario de edición para un servicio existente.
     *
     * @return void
     */
    public function edit(): void
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($id <= 0) {
            header('Location: /index.php?controller=service&action=index&error=not_found');
            exit;
        }

        $service = $this->serviceModel->getById($id);

        if ($service === false) {
            header('Location: /index.php?controller=service&action=index&error=not_found');
            exit;
        }

        $errors = [];
        require_once __DIR__ . '/../views/services/edit.php';
    }

    /**
     * Procesa la actualización de un servicio existente.
     *
     * @return void
     */
    public function update(): void
    {
        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

        if ($id <= 0) {
            header('Location: /index.php?controller=service&action=index&error=not_found');
            exit;
        }

        $existing = $this->serviceModel->getById($id);

        if ($existing === false) {
            header('Location: /index.php?controller=service&action=index&error=not_found');
            exit;
        }

        $errors = $this->validate($_POST, $id);

        if (empty($errors)) {
            $this->serviceModel->update($id, $_POST);
            header('Location: /index.php?controller=service&action=index&success=updated');
            exit;
        }

        $service = array_merge($existing, $_POST);
        require_once __DIR__ . '/../views/services/edit.php';
    }

    /**
     * Elimina un servicio por ID.
     *
     * @return void
     */
    public function delete(): void
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($id > 0) {
            $this->serviceModel->delete($id);
            header('Location: /index.php?controller=service&action=index&success=deleted');
        } else {
            header('Location: /index.php?controller=service&action=index&error=delete_failed');
        }
        exit;
    }

    /**
     * Valida en el servidor los datos recibidos del formulario de servicios.
     *
     * @param array<string, mixed> $data Datos del formulario
     * @param int|null $excludeId ID a excluir en validación de unicidad
     * @return array<string, string> Errores de validación por campo
     */
    private function validate(array $data, ?int $excludeId = null): array
    {
        $errors = [];

        $name = isset($data['name']) ? trim((string) $data['name']) : '';
        if ($name === '') {
            $errors['name'] = 'El nombre del servicio es requerido';
        } elseif ($this->serviceModel->nameExists($name, $excludeId)) {
            $errors['name'] = 'Ya existe un servicio con este nombre';
        }

        $category = isset($data['category']) ? trim((string) $data['category']) : '';
        if ($category === '') {
            $errors['category'] = 'La categoría es requerida';
        }

        $priceRaw = isset($data['price']) ? trim((string) $data['price']) : '';
        if ($priceRaw === '' || !is_numeric($priceRaw) || (float) $priceRaw < 0) {
            $errors['price'] = 'El precio debe ser un número mayor o igual a 0';
        }

        $durationRaw = isset($data['duration_minutes']) ? trim((string) $data['duration_minutes']) : '';
        $durationInt = filter_var($durationRaw, FILTER_VALIDATE_INT);
        if ($durationInt === false || $durationInt <= 0) {
            $errors['duration_minutes'] = 'La duración debe ser un número entero mayor a 0';
        }

        $status = isset($data['status']) ? (string) $data['status'] : 'active';
        if (!in_array($status, self::ALLOWED_STATUSES, true)) {
            $errors['status'] = 'El estado seleccionado no es válido';
        }

        return $errors;
    }
}
