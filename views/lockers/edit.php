<?php

/**
 * Vista: Editar Casillero
 *
 * Formulario para actualizar los datos de un casillero existente.
 */

require_once __DIR__ . '/../layouts/header.php';
$selectedSize = isset($locker['size']) ? (string) $locker['size'] : 'medium';
$selectedStatus = isset($locker['status']) ? (string) $locker['status'] : 'available';
$selectedMemberId = isset($locker['member_id']) && $locker['member_id'] !== null
    ? (string) $locker['member_id']
    : '';
?>

<section class="page-header">
    <h2>Editar Casillero</h2>
</section>

<form method="POST" action="/index.php?controller=locker&action=update" class="form" novalidate>
    <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $locker['id'], ENT_QUOTES, 'UTF-8'); ?>">

    <div class="form-group">
        <label for="locker_number">Número de Casillero *</label>
        <input type="text"
               id="locker_number"
               name="locker_number"
               required
               value="<?php echo htmlspecialchars((string) ($locker['locker_number'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
               <?php if (isset($errors['locker_number'])): ?>
               class="error" aria-invalid="true" aria-describedby="locker_number-error"
               <?php endif; ?>>
        <?php if (isset($errors['locker_number'])): ?>
            <span id="locker_number-error" class="error-message" role="alert">
                <?php echo htmlspecialchars((string) $errors['locker_number'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="size">Tamaño *</label>
        <select id="size"
                name="size"
                required
                <?php if (isset($errors['size'])): ?>
                class="error" aria-invalid="true" aria-describedby="size-error"
                <?php endif; ?>>
            <option value="small" <?php if ($selectedSize === 'small'): ?>selected<?php endif; ?>>Pequeño</option>
            <option value="medium" <?php if ($selectedSize === 'medium'): ?>selected<?php endif; ?>>Mediano</option>
            <option value="large" <?php if ($selectedSize === 'large'): ?>selected<?php endif; ?>>Grande</option>
        </select>
        <?php if (isset($errors['size'])): ?>
            <span id="size-error" class="error-message" role="alert">
                <?php echo htmlspecialchars((string) $errors['size'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="location">Ubicación *</label>
        <input type="text"
               id="location"
               name="location"
               required
               value="<?php echo htmlspecialchars((string) ($locker['location'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
               <?php if (isset($errors['location'])): ?>
               class="error" aria-invalid="true" aria-describedby="location-error"
               <?php endif; ?>>
        <?php if (isset($errors['location'])): ?>
            <span id="location-error" class="error-message" role="alert">
                <?php echo htmlspecialchars((string) $errors['location'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="member_id">Miembro Asignado (Opcional)</label>
        <select id="member_id"
                name="member_id"
                <?php if (isset($errors['member_id'])): ?>
                class="error" aria-invalid="true" aria-describedby="member_id-error"
                <?php endif; ?>>
            <option value="">-- Sin asignar --</option>
            <?php foreach ($members as $member): ?>
                <?php $memberIdStr = (string) $member['id']; ?>
                <option value="<?php echo htmlspecialchars($memberIdStr, ENT_QUOTES, 'UTF-8'); ?>"
                        <?php if ($selectedMemberId === $memberIdStr): ?>selected<?php endif; ?>>
                    <?php echo htmlspecialchars((string) $member['name'], ENT_QUOTES, 'UTF-8'); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['member_id'])): ?>
            <span id="member_id-error" class="error-message" role="alert">
                <?php echo htmlspecialchars((string) $errors['member_id'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="assigned_date">Fecha de Asignación (Opcional)</label>
        <input type="date"
               id="assigned_date"
               name="assigned_date"
               value="<?php echo htmlspecialchars((string) ($locker['assigned_date'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
               <?php if (isset($errors['assigned_date'])): ?>
               class="error" aria-invalid="true" aria-describedby="assigned_date-error"
               <?php endif; ?>>
        <?php if (isset($errors['assigned_date'])): ?>
            <span id="assigned_date-error" class="error-message" role="alert">
                <?php echo htmlspecialchars((string) $errors['assigned_date'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="status">Estado *</label>
        <select id="status"
                name="status"
                required
                <?php if (isset($errors['status'])): ?>
                class="error" aria-invalid="true" aria-describedby="status-error"
                <?php endif; ?>>
            <option value="available" <?php if ($selectedStatus === 'available'): ?>selected<?php endif; ?>>Disponible</option>
            <option value="occupied" <?php if ($selectedStatus === 'occupied'): ?>selected<?php endif; ?>>Ocupado</option>
            <option value="maintenance" <?php if ($selectedStatus === 'maintenance'): ?>selected<?php endif; ?>>Mantenimiento</option>
        </select>
        <?php if (isset($errors['status'])): ?>
            <span id="status-error" class="error-message" role="alert">
                <?php echo htmlspecialchars((string) $errors['status'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="notes">Notas</label>
        <textarea id="notes" name="notes" rows="3"><?php echo htmlspecialchars((string) ($locker['notes'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="/index.php?controller=locker&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
