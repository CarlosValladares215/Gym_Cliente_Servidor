<?php

/**
 * Vista: Lista de Casilleros
 *
 * Muestra la tabla de casilleros registrados y su asignación a miembros.
 */

require_once __DIR__ . '/../layouts/header.php';

$sizeLabels = [
    'small' => 'Pequeño',
    'medium' => 'Mediano',
    'large' => 'Grande',
];

$statusBadges = [
    'available' => ['class' => 'badge-success', 'label' => 'Disponible'],
    'occupied' => ['class' => 'badge-warning', 'label' => 'Ocupado'],
    'maintenance' => ['class' => 'badge-danger', 'label' => 'Mantenimiento'],
];
?>

<section class="page-header">
    <h2>Gestión de Casilleros</h2>
    <div class="actions">
        <a href="/index.php?controller=locker&action=create" class="btn btn-primary">+ Nuevo Casillero</a>
    </div>
</section>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Número</th>
                <th>Tamaño</th>
                <th>Ubicación</th>
                <th>Miembro Asignado</th>
                <th>Fecha Asignación</th>
                <th>Estado</th>
                <th>Notas</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($lockers)): ?>
                <tr>
                    <td colspan="9" class="text-center">No hay casilleros registrados</td>
                </tr>
            <?php else: ?>
                <?php foreach ($lockers as $locker): ?>
                    <?php
                    $sizeKey = (string) ($locker['size'] ?? '');
                    $sizeLabel = $sizeLabels[$sizeKey] ?? $sizeKey;
                    $statusKey = (string) ($locker['status'] ?? 'available');
                    $statusInfo = $statusBadges[$statusKey] ?? ['class' => 'badge-secondary', 'label' => $statusKey];
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars((string) $locker['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars((string) $locker['locker_number'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars((string) $sizeLabel, ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars((string) $locker['location'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars((string) ($locker['member_name'] ?? 'Sin asignar'), ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars((string) ($locker['assigned_date'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>
                            <span class="badge <?php echo htmlspecialchars((string) $statusInfo['class'], ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo htmlspecialchars((string) $statusInfo['label'], ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars((string) ($locker['notes'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></td>
                        <td class="actions-cell">
                            <a href="/index.php?controller=locker&action=edit&id=<?php echo htmlspecialchars((string) $locker['id'], ENT_QUOTES, 'UTF-8'); ?>"
                               class="btn btn-sm btn-secondary">Editar</a>
                            <a href="/index.php?controller=locker&action=delete&id=<?php echo htmlspecialchars((string) $locker['id'], ENT_QUOTES, 'UTF-8'); ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('¿Está seguro de eliminar este casillero?')">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
