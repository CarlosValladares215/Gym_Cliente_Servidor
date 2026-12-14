<?php

/**
 * Modelo de Producto de Gimnasio
 *
 * Representa la capa de acceso a datos para los productos e inventario
 * del gimnasio.
 */

require_once __DIR__ . '/../config/database.php';

class Product
{
    /** @var PDO */
    private $db;

    public function __construct()
    {
        $database = Database::getInstance();
        $this->db = $database->getConnection();
    }

    /**
     * Obtiene todos los productos ordenados por fecha de creación descendente.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $stmt = $this->db->prepare('SELECT * FROM products ORDER BY created_at DESC, id DESC');
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Obtiene un producto por su ID.
     *
     * @param int $id ID del producto
     * @return array<string, mixed>|false
     */
    public function getById(int $id)
    {
        $stmt = $this->db->prepare('SELECT * FROM products WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    /**
     * Crea un nuevo producto en la base de datos.
     *
     * @param array<string, mixed> $data Datos del producto
     * @return int ID del producto creado
     */
    public function create(array $data): int
    {
        $sql = 'INSERT INTO products (
                    sku, name, category, price, stock, description, status
                ) VALUES (
                    :sku, :name, :category, :price, :stock, :description, :status
                )';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'sku' => trim((string) $data['sku']),
            'name' => trim((string) $data['name']),
            'category' => trim((string) $data['category']),
            'price' => round((float) $data['price'], 2),
            'stock' => (int) $data['stock'],
            'description' => $this->normalizeNullableString($data['description'] ?? null),
            'status' => (string) ($data['status'] ?? 'available'),
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Actualiza un producto existente.
     *
     * @param int $id ID del producto
     * @param array<string, mixed> $data Datos actualizados
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE products
                SET sku = :sku,
                    name = :name,
                    category = :category,
                    price = :price,
                    stock = :stock,
                    description = :description,
                    status = :status
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'sku' => trim((string) $data['sku']),
            'name' => trim((string) $data['name']),
            'category' => trim((string) $data['category']),
            'price' => round((float) $data['price'], 2),
            'stock' => (int) $data['stock'],
            'description' => $this->normalizeNullableString($data['description'] ?? null),
            'status' => (string) ($data['status'] ?? 'available'),
        ]);
    }

    /**
     * Elimina un producto por su ID.
     *
     * @param int $id ID del producto
     * @return bool
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM products WHERE id = :id');

        return $stmt->execute(['id' => $id]);
    }

    /**
     * Verifica si un SKU ya está registrado en la base de datos.
     *
     * @param string $sku SKU a verificar
     * @param int|null $excludeId ID a excluir en edición
     * @return bool
     */
    public function skuExists(string $sku, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM products WHERE sku = :sku';
        $params = ['sku' => trim($sku)];

        if ($excludeId !== null) {
            $sql .= ' AND id != :exclude_id';
            $params['exclude_id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Normaliza una cadena opcional, devolviendo null si está vacía.
     *
     * @param mixed $value Cadena opcional
     * @return string|null
     */
    private function normalizeNullableString($value): ?string
    {
        $trimmed = trim((string) $value);

        return $trimmed === '' ? null : $trimmed;
    }
}
