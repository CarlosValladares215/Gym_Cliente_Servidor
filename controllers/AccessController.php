<?php

/**
 * Controlador de Accesos
 *
 * Maneja las peticiones HTTP para el módulo de control de accesos del gimnasio,
 * incluyendo registro de entradas, salidas rápidas (checkout) y edición.
 */

require_once __DIR__ . '/../models/AccessLog.php';
require_once __DIR__ . '/../models/Member.php';

class AccessController
{
    /** @var AccessLog */
    private $accessLogModel;

    /** @var Member */
    private $memberModel;

    /** @var array<int, string> */
    private const ALLOWED_STATUSES = ['granted', 'denied'];

    public function __construct()
    {
        $this->accessLogModel = new AccessLog();
        $this->memberModel = new Member();
    }

    /**
     * Lista todos los registros de acceso.
     *
     * @return void
     */
    public function index(): void
    {
        $accessLogs = $this->accessLogModel->getAll();

        require_once __DIR__ . '/../views/access/index.php';
    }

    /**
     * Muestra el formulario para registrar un nuevo acceso.
     *
     * @return void
     */
    public function create(): void
    {
        $errors = [];
        $members = $this->memberModel->getAll();

        require_once __DIR__ . '/../views/access/create.php';
    }

    /**
     * Procesa el formulario de creación de un registro de acceso.
     *
     * @return void
     */
    public function store(): void
    {
        $errors = $this->validate($_POST);

        if (empty($errors)) {
            $this->accessLogModel->create($_POST);
            header('Location: /index.php?controller=access&action=index&success=created');
            exit;
        }

        $members = $this->memberModel->getAll();

        require_once __DIR__ . '/../views/access/create.php';
    }

    /**
     * Muestra el formulario de edición de un registro de acceso.
     *
     * @return void
     */
    public function edit(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id === false || $id === null || $id <= 0) {
            header('Location: /index.php?controller=access&action=index&error=not_found');
            exit;
        }

        $accessLog = $this->accessLogModel->getById($id);

        if ($accessLog === false) {
            header('Location: /index.php?controller=access&action=index&error=not_found');
            exit;
        }

        $errors = [];
        $members = $this->memberModel->getAll();

        require_once __DIR__ . '/../views/access/edit.php';
    }

    /**
     * Procesa la actualización de un registro de acceso existente.
     *
     * @return void
     */
    public function update(): void
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($id === false || $id === null || $id <= 0) {
            header('Location: /index.php?controller=access&action=index&error=not_found');
            exit;
        }

        $errors = $this->validate($_POST);

        if (empty($errors)) {
            $this->accessLogModel->update($id, $_POST);
            header('Location: /index.php?controller=access&action=index&success=updated');
            exit;
        }

        $accessLog = $this->accessLogModel->getById($id);
        if ($accessLog === false) {
            header('Location: /index.php?controller=access&action=index&error=not_found');
            exit;
        }

        $accessLog = array_merge($accessLog, $_POST);
        $members = $this->memberModel->getAll();

        require_once __DIR__ . '/../views/access/edit.php';
    }

    /**
     * Registra la salida rápida (checkout) con CURRENT_TIMESTAMP para un acceso activo.
     *
     * @return void
     */
    public function checkout(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id === false || $id === null || $id <= 0) {
            header('Location: /index.php?controller=access&action=index&error=not_found');
            exit;
        }

        $accessLog = $this->accessLogModel->getById($id);
        if ($accessLog === false) {
            header('Location: /index.php?controller=access&action=index&error=not_found');
            exit;
        }

        $this->accessLogModel->checkout($id);
        header('Location: /index.php?controller=access&action=index&success=updated');
        exit;
    }

    /**
     * Elimina un registro de acceso.
     *
     * @return void
     */
    public function delete(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id !== false && $id !== null && $id > 0) {
            $this->accessLogModel->delete($id);
            header('Location: /index.php?controller=access&action=index&success=deleted');
        } else {
            header('Location: /index.php?controller=access&action=index&error=delete_failed');
        }
        exit;
    }

    /**
     * Valida los datos del formulario de registro de acceso en el servidor.
     *
     * @param array<string, mixed> $data Datos recibidos
     * @return array<string, string>
     */
    private function validate(array $data): array
    {
        $errors = [];

        $memberId = filter_var($data['member_id'] ?? null, FILTER_VALIDATE_INT);
        if ($memberId === false || $memberId <= 0) {
            $errors['member_id'] = 'Debe seleccionar un miembro válido';
        } elseif ($this->memberModel->getById($memberId) === false) {
            $errors['member_id'] = 'El miembro seleccionado no existe';
        }

        $entryTime = trim((string) ($data['entry_time'] ?? ''));
        $entryTimestamp = $entryTime !== '' ? strtotime(str_replace('T', ' ', $entryTime)) : false;
        if ($entryTime === '') {
            $errors['entry_time'] = 'La fecha y hora de entrada es requerida';
        } elseif ($entryTimestamp === false) {
            $errors['entry_time'] = 'La fecha y hora de entrada no es válida';
        }

        $exitTime = trim((string) ($data['exit_time'] ?? ''));
        if ($exitTime !== '') {
            $exitTimestamp = strtotime(str_replace('T', ' ', $exitTime));
            if ($exitTimestamp === false) {
                $errors['exit_time'] = 'La fecha y hora de salida no es válida';
            } elseif ($entryTimestamp !== false && $exitTimestamp < $entryTimestamp) {
                $errors['exit_time'] = 'La hora de salida no puede ser anterior a la entrada';
            }
        }

        $accessZone = trim((string) ($data['access_zone'] ?? ''));
        if ($accessZone === '') {
            $errors['access_zone'] = 'La zona de acceso es requerida';
        } elseif (strlen($accessZone) > 50) {
            $errors['access_zone'] = 'La zona de acceso no puede exceder los 50 caracteres';
        }

        $accessStatus = (string) ($data['access_status'] ?? '');
        if (!in_array($accessStatus, self::ALLOWED_STATUSES, true)) {
            $errors['access_status'] = 'El estado de acceso no es válido';
        }

        return $errors;
    }
}
