<?php
/**
 * Vista: Lista de Miembros
 * 
 * CLIENTE: Esta vista se renderiza en el navegador del usuario.
 * Muestra los datos que el SERVIDOR envió después de procesar la petición.
 */

require_once __DIR__ . '/../layouts/header.php';
?>

<h2>Gestión de Miembros</h2>

<!-- CLIENTE: Botón que envía petición GET al SERVIDOR -->
<div class="actions">
    <a href="/index.php?controller=member&action=create" class="btn btn-primary">➕ Nuevo Miembro</a>
</div>

<!-- CLIENTE: Tabla que muestra datos recibidos del SERVIDOR -->
<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Teléfono</th>
            <th>Fecha Inscripción</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($members)): ?>
            <tr>
                <td colspan="7" class="text-center">No hay miembros registrados</td>
            </tr>
        <?php else: ?>
            <?php foreach ($members as $member): ?>
                <tr>
                    <td><?php echo htmlspecialchars((string) $member['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars((string) $member['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars((string) $member['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars((string) ($member['phone'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars((string) $member['registration_date'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                        <span class="badge badge-<?php if ($member['status'] === 'active') { echo 'success'; } else { echo 'warning'; } ?>">
                            <?php echo htmlspecialchars((string) $member['status'], ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                    </td>
                    <td class="actions-cell">
                        <!-- CLIENTE: Enlaces que envían peticiones al SERVIDOR -->
                        <a href="/index.php?controller=member&action=edit&id=<?php echo htmlspecialchars((string) $member['id'], ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-sm btn-secondary">Editar</a>
                        <a href="/index.php?controller=member&action=delete&id=<?php echo htmlspecialchars((string) $member['id'], ENT_QUOTES, 'UTF-8'); ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('¿Está seguro de eliminar este miembro?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>




