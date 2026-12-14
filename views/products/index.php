<?php

/**
 * Vista: Lista de Productos del Gimnasio
 */

require_once __DIR__ . '/../layouts/header.php';
?>

<section class="page-header">
    <h2>Productos del Gimnasio</h2>
    <div class="actions">
        <a href="/index.php?controller=product&action=create" class="btn btn-primary">+ Nuevo Producto</a>
    </div>
</section>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>SKU</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($products)): ?>
                <tr>
                    <td colspan="8" class="text-center">No hay productos registrados</td>
                </tr>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
                    <?php
                    $status = (string) ($product['status'] ?? 'available');
                    if ($status === 'available') {
                        $badgeClass = 'badge-success';
                        $statusLabel = 'Disponible';
                    } elseif ($status === 'out_of_stock') {
                        $badgeClass = 'badge-warning';
                        $statusLabel = 'Agotado';
                    } else {
                        $badgeClass = 'badge-warning';
                        $statusLabel = 'Descontinuado';
                    }
                    $formattedPrice = '$' . number_format((float) $product['price'], 2);
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars((string) $product['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars((string) $product['sku'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars((string) $product['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars((string) $product['category'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($formattedPrice, ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars((string) $product['stock'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>
                            <span class="badge <?php echo htmlspecialchars($badgeClass, ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo htmlspecialchars($statusLabel, ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </td>
                        <td class="actions-cell">
                            <a href="/index.php?controller=product&action=edit&id=<?php echo htmlspecialchars((string) $product['id'], ENT_QUOTES, 'UTF-8'); ?>"
                               class="btn btn-sm btn-secondary">
                                Editar
                            </a>
                            <a href="/index.php?controller=product&action=delete&id=<?php echo htmlspecialchars((string) $product['id'], ENT_QUOTES, 'UTF-8'); ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('¿Está seguro de eliminar este producto?')">
                                Eliminar
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
