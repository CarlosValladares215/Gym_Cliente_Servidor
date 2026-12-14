<?php

/**
 * Vista: Lista de Rutinas de Ejercicios
 */

require_once __DIR__ . '/../layouts/header.php';

$difficultyLabels = [
    'beginner' => 'Principiante',
    'intermediate' => 'Intermedio',
    'advanced' => 'Avanzado',
];

$statusLabels = [
    'active' => 'Activa',
    'completed' => 'Completada',
    'paused' => 'Pausada',
];
?>

<section class="page-header">
    <div>
        <h2>Rutinas de Ejercicios</h2>
        <p>Planes de entrenamiento personalizados por miembro.</p>
    </div>
    <div class="actions">
        <a href="/index.php?controller=routine&action=create" class="btn btn-primary">Nueva Rutina</a>
    </div>
</section>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Miembro</th>
                <th>Rutina</th>
                <th>Objetivo</th>
                <th>Dificultad</th>
                <th>Días/Sem</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($routines)) : ?>
                <tr>
                    <td colspan="8" class="text-center">No hay rutinas de ejercicios registradas</td>
                </tr>
            <?php else : ?>
                <?php foreach ($routines as $routine) : ?>
                    <?php
                    $difficultyKey = (string) ($routine['difficulty'] ?? '');
                    $difficultyText = $difficultyLabels[$difficultyKey] ?? $difficultyKey;
                    $difficultyBadge = 'badge-warning';
                    if ($difficultyKey === 'beginner') {
                        $difficultyBadge = 'badge-success';
                    } elseif ($difficultyKey === 'advanced') {
                        $difficultyBadge = 'badge-danger';
                    }

                    $statusKey = (string) ($routine['status'] ?? '');
                    $statusText = $statusLabels[$statusKey] ?? $statusKey;
                    $statusBadge = 'badge-warning';
                    if ($statusKey === 'active') {
                        $statusBadge = 'badge-success';
                    } elseif ($statusKey === 'completed') {
                        $statusBadge = 'badge-info';
                    }
                    $routineId = (string) $routine['id'];
                    $editUrl = '/index.php?controller=routine&action=edit&id=' . $routineId;
                    $deleteUrl = '/index.php?controller=routine&action=delete&id=' . $routineId;
                    $daysValue = (string) $routine['days_per_week'];
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($routineId, ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars((string) $routine['member_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars((string) $routine['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars((string) $routine['goal'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>
                            <span class="badge <?php echo htmlspecialchars($difficultyBadge, ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo htmlspecialchars((string) $difficultyText, ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars($daysValue, ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>
                            <span class="badge <?php echo htmlspecialchars($statusBadge, ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo htmlspecialchars((string) $statusText, ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </td>
                        <td class="actions-cell">
                            <a href="<?php echo htmlspecialchars($editUrl, ENT_QUOTES, 'UTF-8'); ?>"
                               class="btn btn-sm btn-secondary">Editar</a>
                            <a href="<?php echo htmlspecialchars($deleteUrl, ENT_QUOTES, 'UTF-8'); ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('¿Está seguro de eliminar esta rutina?')">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
