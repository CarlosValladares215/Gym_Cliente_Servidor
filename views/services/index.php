<?php

/**
 * Vista: Lista de Servicios
 *
 * Muestra la tabla de servicios registrados en el gimnasio.
 */

require_once __DIR__ . '/../layouts/header.php';
?>

<section class="page-header">
    <h2>Gestión de Servicios</h2>
    <div class="actions">
        <a href="/index.php?controller=service&action=create" class="btn btn-primary">+ Nuevo Servicio</a>
    </div>
</section>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Duración (min)</th>
                <th>Descripción</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($services)): ?>
                <tr>
                    <td colspan="8" class="text-center">No hay servicios registrados</td>
                </tr>
            <?php else: ?>
                <?php foreach ($services as $service): ?>
                    <?php
                    $isActive = ($service['status'] ?? '') === 'active';
                    $badgeClass = $isActive ? 'badge-success' : 'badge-warning';
                    $statusLabel = $isActive ? 'Activo' : 'Inactivo';
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars((string) $service['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars((string) $service['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars((string) $service['category'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>$<?php echo htmlspecialchars(number_format((float) $service['price'], 2), ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars((string) $service['duration_minutes'], ENT_QUOTES, 'UTF-8'); ?> min</td>
                        <td><?php echo htmlspecialchars((string) ($service['description'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>
                            <span class="badge <?php echo htmlspecialchars((string) $badgeClass, ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo htmlspecialchars((string) $statusLabel, ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </td>
                        <td class="actions-cell">
                            <a href="/index.php?controller=service&action=edit&id=<?php echo htmlspecialchars((string) $service['id'], ENT_QUOTES, 'UTF-8'); ?>"
                               class="btn btn-sm btn-secondary">Editar</a>
                            <a href="/index.php?controller=service&action=delete&id=<?php echo htmlspecialchars((string) $service['id'], ENT_QUOTES, 'UTF-8'); ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('¿Está seguro de eliminar este servicio?')">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
