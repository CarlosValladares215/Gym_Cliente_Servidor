<?php

/**
 * Vista: Lista de Planes de Alimentación - Dieta Semanal
 */

require_once __DIR__ . '/../layouts/header.php';

$statusLabels = [
    'active' => 'Activo',
    'inactive' => 'Inactivo',
];
?>

<section class="page-header">
    <div>
        <h2>Alimentación - Dieta Semanal</h2>
        <p>Planes nutricionales semanales asignados a los miembros del gimnasio.</p>
    </div>
    <div class="actions">
        <a href="/index.php?controller=diet&action=create" class="btn btn-primary">Nuevo Plan de Dieta</a>
    </div>
</section>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Miembro</th>
                <th>Plan de Dieta</th>
                <th>Objetivo</th>
                <th>Calorías/Día</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($diets)) : ?>
                <tr>
                    <td colspan="7" class="text-center">No hay planes de dieta registrados</td>
                </tr>
            <?php else : ?>
                <?php foreach ($diets as $diet) : ?>
                    <?php
                    $statusKey = (string) ($diet['status'] ?? '');
                    $statusText = $statusLabels[$statusKey] ?? $statusKey;
                    $statusBadge = $statusKey === 'active' ? 'badge-success' : 'badge-warning';
                    $dietId = (string) $diet['id'];
                    $showUrl = '/index.php?controller=diet&action=show&id=' . $dietId;
                    $editUrl = '/index.php?controller=diet&action=edit&id=' . $dietId;
                    $deleteUrl = '/index.php?controller=diet&action=delete&id=' . $dietId;
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($dietId, ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars((string) $diet['member_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars((string) $diet['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars((string) $diet['goal'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>
                            <?php echo htmlspecialchars((string) $diet['daily_calories'], ENT_QUOTES, 'UTF-8'); ?> kcal
                        </td>
                        <td>
                            <span class="badge <?php echo htmlspecialchars($statusBadge, ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo htmlspecialchars((string) $statusText, ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </td>
                        <td class="actions-cell">
                            <a href="<?php echo htmlspecialchars($showUrl, ENT_QUOTES, 'UTF-8'); ?>"
                               class="btn btn-sm btn-primary">Ver Semana</a>
                            <a href="<?php echo htmlspecialchars($editUrl, ENT_QUOTES, 'UTF-8'); ?>"
                               class="btn btn-sm btn-secondary">Editar</a>
                            <a href="<?php echo htmlspecialchars($deleteUrl, ENT_QUOTES, 'UTF-8'); ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('¿Está seguro de eliminar este plan de dieta?')">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
