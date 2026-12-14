<?php

/**
 * Controlador de Productos del Gimnasio
 *
 * Maneja las peticiones HTTP para el catálogo e inventario de productos del gimnasio.
 */

require_once __DIR__ . '/../models/Product.php';

class ProductController
{
    /** @var Product */
    private $productModel;

    /** @var array<int, string> */
    private const ALLOWED_STATUSES = ['available', 'out_of_stock', 'discontinued'];

    public function __construct()
    {
        $this->productModel = new Product();
    }

    /**
     * Lista todos los productos del inventario.
     *
     * @return void
     */
    public function index(): void
    {
        $products = $this->productModel->getAll();

        require_once __DIR__ . '/../views/products/index.php';
    }

    /**
     * Muestra el formulario para crear un nuevo producto.
     *
     * @return void
     */
    public function create(): void
    {
        $errors = [];

        require_once __DIR__ . '/../views/products/create.php';
    }

    /**
     * Procesa la creación de un nuevo producto.
     *
     * @return void
     */
    public function store(): void
    {
        $errors = $this->validate($_POST);

        if (empty($errors)) {
            $this->productModel->create($_POST);
            header('Location: /index.php?controller=product&action=index&success=created');
            exit;
        }

        require_once __DIR__ . '/../views/products/create.php';
    }

    /**
     * Muestra el formulario de edición para un producto existente.
     *
     * @return void
     */
    public function edit(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id === false || $id === null || $id <= 0) {
            header('Location: /index.php?controller=product&action=index&error=not_found');
            exit;
        }

        $product = $this->productModel->getById($id);

        if ($product === false) {
            header('Location: /index.php?controller=product&action=index&error=not_found');
            exit;
        }

        $errors = [];

        require_once __DIR__ . '/../views/products/edit.php';
    }

    /**
     * Procesa la actualización de un producto existente.
     *
     * @return void
     */
    public function update(): void
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($id === false || $id === null || $id <= 0) {
            header('Location: /index.php?controller=product&action=index&error=not_found');
            exit;
        }

        $errors = $this->validate($_POST, $id);

        if (empty($errors)) {
            $this->productModel->update($id, $_POST);
            header('Location: /index.php?controller=product&action=index&success=updated');
            exit;
        }

        $product = $this->productModel->getById($id);
        if ($product === false) {
            header('Location: /index.php?controller=product&action=index&error=not_found');
            exit;
        }

        $product = array_merge($product, $_POST);

        require_once __DIR__ . '/../views/products/edit.php';
    }

    /**
     * Elimina un producto del inventario.
     *
     * @return void
     */
    public function delete(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id !== false && $id !== null && $id > 0) {
            $this->productModel->delete($id);
            header('Location: /index.php?controller=product&action=index&success=deleted');
        } else {
            header('Location: /index.php?controller=product&action=index&error=delete_failed');
        }
        exit;
    }

    /**
     * Valida los datos del formulario de producto en el servidor.
     *
     * @param array<string, mixed> $data Datos recibidos
     * @param int|null $excludeId ID a excluir en validación de SKU único
     * @return array<string, string>
     */
    private function validate(array $data, ?int $excludeId = null): array
    {
        $errors = [];

        $sku = trim((string) ($data['sku'] ?? ''));
        if ($sku === '') {
            $errors['sku'] = 'El SKU es requerido';
        } elseif (strlen($sku) > 50) {
            $errors['sku'] = 'El SKU no puede exceder los 50 caracteres';
        } elseif ($this->productModel->skuExists($sku, $excludeId)) {
            $errors['sku'] = 'El SKU ya está registrado en otro producto';
        }

        $name = trim((string) ($data['name'] ?? ''));
        if ($name === '') {
            $errors['name'] = 'El nombre del producto es requerido';
        } elseif (strlen($name) > 150) {
            $errors['name'] = 'El nombre no puede exceder los 150 caracteres';
        }

        $category = trim((string) ($data['category'] ?? ''));
        if ($category === '') {
            $errors['category'] = 'La categoría es requerida';
        } elseif (strlen($category) > 100) {
            $errors['category'] = 'La categoría no puede exceder los 100 caracteres';
        }

        $priceRaw = isset($data['price']) ? trim((string) $data['price']) : '';
        if ($priceRaw === '') {
            $errors['price'] = 'El precio es requerido';
        } elseif (!is_numeric($priceRaw) || (float) $priceRaw < 0) {
            $errors['price'] = 'El precio debe ser un número mayor o igual a 0';
        }

        $stockRaw = isset($data['stock']) ? trim((string) $data['stock']) : '';
        $stockInt = filter_var($stockRaw, FILTER_VALIDATE_INT);
        if ($stockRaw === '') {
            $errors['stock'] = 'El stock es requerido';
        } elseif ($stockInt === false || $stockInt < 0) {
            $errors['stock'] = 'El stock debe ser un número entero mayor o igual a 0';
        }

        $status = (string) ($data['status'] ?? 'available');
        if (!in_array($status, self::ALLOWED_STATUSES, true)) {
            $errors['status'] = 'El estado del producto no es válido';
        }

        return $errors;
    }
}
