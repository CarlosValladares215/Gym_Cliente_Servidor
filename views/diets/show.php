<?php

/**
 * Vista: Detalle Semanal de Dieta (7 días)
 */

require_once __DIR__ . '/../layouts/header.php';

$statusKey = (string) ($diet['status'] ?? '');
$statusText = $statusKey === 'active' ? 'Activo' : 'Inactivo';
$statusBadge = $statusKey === 'active' ? 'badge-success' : 'badge-warning';
$dietId = (string) $diet['id'];
$editUrl = '/index.php?controller=diet&action=edit&id=' . $dietId;

$weekSchedule = [
    'Lunes' => (string) ($diet['monday_menu'] ?? ''),
    'Martes' => (string) ($diet['tuesday_menu'] ?? ''),
    'Miércoles' => (string) ($diet['wednesday_menu'] ?? ''),
    'Jueves' => (string) ($diet['thursday_menu'] ?? ''),
    'Viernes' => (string) ($diet['friday_menu'] ?? ''),
    'Sábado' => (string) ($diet['saturday_menu'] ?? ''),
    'Domingo' => (string) ($diet['sunday_menu'] ?? ''),
];
?>

<section class="page-header">
    <div>
        <h2><?php echo htmlspecialchars((string) $diet['name'], ENT_QUOTES, 'UTF-8'); ?></h2>
        <p>
            Miembro:
            <strong><?php echo htmlspecialchars((string) $diet['member_name'], ENT_QUOTES, 'UTF-8'); ?></strong>
            &middot;
            Objetivo:
            <strong><?php echo htmlspecialchars((string) $diet['goal'], ENT_QUOTES, 'UTF-8'); ?></strong>
            &middot;
            Calorías diarias:
            <strong><?php echo htmlspecialchars((string) $diet['daily_calories'], ENT_QUOTES, 'UTF-8'); ?> kcal</strong>
            &middot;
            <span class="badge <?php echo htmlspecialchars($statusBadge, ENT_QUOTES, 'UTF-8'); ?>">
                <?php echo htmlspecialchars($statusText, ENT_QUOTES, 'UTF-8'); ?>
            </span>
        </p>
    </div>
    <div class="actions">
        <a href="<?php echo htmlspecialchars($editUrl, ENT_QUOTES, 'UTF-8'); ?>"
           class="btn btn-primary">Editar Plan</a>
        <a href="/index.php?controller=diet&action=index" class="btn btn-secondary">Volver al Listado</a>
    </div>
</section>

<section aria-labelledby="weekly-schedule-heading">
    <h3 id="weekly-schedule-heading">Planificación Semanal de Comidas</h3>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Día</th>
                    <th>Menú Planificado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($weekSchedule as $dayName => $menuContent) : ?>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars((string) $dayName, ENT_QUOTES, 'UTF-8'); ?></strong>
                        </td>
                        <td>
                            <?php echo nl2br(htmlspecialchars($menuContent, ENT_QUOTES, 'UTF-8')); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php if (!empty($diet['notes'])) : ?>
    <section class="diet-notes" aria-labelledby="diet-notes-heading">
        <h3 id="diet-notes-heading">Notas y Recomendaciones</h3>
        <p><?php echo nl2br(htmlspecialchars((string) $diet['notes'], ENT_QUOTES, 'UTF-8')); ?></p>
    </section>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
