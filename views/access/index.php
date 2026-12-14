<?php

/**
 * Vista: Lista de Registros de Acceso
 */

require_once __DIR__ . '/../layouts/header.php';
?>

<section class="page-header">
    <h2>Control de Accesos</h2>
    <div class="actions">
        <a href="/index.php?controller=access&action=create" class="btn btn-primary">+ Nuevo Acceso</a>
    </div>
</section>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Miembro</th>
                <th>Zona</th>
                <th>Entrada</th>
                <th>Salida</th>
                <th>Estado Acceso</th>
                <th>Notas</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($accessLogs)): ?>
                <tr>
                    <td colspan="8" class="text-center">No hay registros de acceso</td>
                </tr>
            <?php else: ?>
                <?php foreach ($accessLogs as $log): ?>
                    <?php
                    $isGranted = ($log['access_status'] ?? '') === 'granted';
                    $statusBadgeClass = $isGranted ? 'badge-success' : 'badge-warning';
                    $statusLabel = $isGranted ? 'Permitido' : 'Denegado';
                    $memberActive = ($log['member_status'] ?? '') === 'active';
                    $memberBadgeClass = $memberActive ? 'badge-success' : 'badge-warning';
                    $isActiveSession = empty($log['exit_time']) && $isGranted;
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars((string) $log['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>
                            <?php echo htmlspecialchars((string) $log['member_name'], ENT_QUOTES, 'UTF-8'); ?>
                            <?php
                            $memberStatusLabels = [
                                'active' => 'Activo',
                                'inactive' => 'Inactivo',
                                'suspended' => 'Suspendido',
                            ];
                            $memberStatusText = $memberStatusLabels[$log['member_status']] ?? $log['member_status'];
                            ?>
                            <span class="badge <?php echo htmlspecialchars($memberBadgeClass, ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo htmlspecialchars((string) $memberStatusText, ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars((string) $log['access_zone'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars((string) $log['entry_time'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>
                            <?php if (!empty($log['exit_time'])): ?>
                                <?php echo htmlspecialchars((string) $log['exit_time'], ENT_QUOTES, 'UTF-8'); ?>
                            <?php elseif ($isGranted): ?>
                                <span class="badge badge-warning">En gimnasio</span>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge <?php echo htmlspecialchars($statusBadgeClass, ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo htmlspecialchars($statusLabel, ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars((string) ($log['notes'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></td>
                        <td class="actions-cell">
                            <?php if ($isActiveSession): ?>
                                <a href="/index.php?controller=access&action=checkout&id=<?php echo htmlspecialchars((string) $log['id'], ENT_QUOTES, 'UTF-8'); ?>"
                                   class="btn btn-sm btn-primary"
                                   onclick="return confirm('¿Registrar salida ahora para este miembro?')">
                                    Salida
                                </a>
                            <?php endif; ?>
                            <a href="/index.php?controller=access&action=edit&id=<?php echo htmlspecialchars((string) $log['id'], ENT_QUOTES, 'UTF-8'); ?>"
                               class="btn btn-sm btn-secondary">
                                Editar
                            </a>
                            <a href="/index.php?controller=access&action=delete&id=<?php echo htmlspecialchars((string) $log['id'], ENT_QUOTES, 'UTF-8'); ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('¿Está seguro de eliminar este registro de acceso?')">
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
