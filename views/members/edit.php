<?php
/**
 * Vista: Editar Miembro
 * 
 * CLIENTE: Formulario que muestra datos del SERVIDOR y permite editarlos
 */

require_once __DIR__ . '/../layouts/header.php';
?>

<h2>Editar Miembro</h2>

<!-- CLIENTE: Formulario que envía datos actualizados al SERVIDOR -->
<form method="POST" action="/index.php?controller=member&action=update" class="form">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $member['id'], ENT_QUOTES, 'UTF-8'); ?>">
    
    <div class="form-group">
        <label for="name">Nombre *</label>
        <input type="text" id="name" name="name" required
               value="<?php echo htmlspecialchars((string) $member['name'], ENT_QUOTES, 'UTF-8'); ?>"
               class="<?php if (isset($errors['name'])) { echo 'error'; } ?>">
        <?php if (isset($errors['name'])): ?>
            <span class="error-message"><?php echo htmlspecialchars((string) $errors['name'], ENT_QUOTES, 'UTF-8'); ?></span>
        <?php endif; ?>
    </div>
    
    <div class="form-group">
        <label for="email">Email *</label>
        <input type="email" id="email" name="email" required
               value="<?php echo htmlspecialchars((string) $member['email'], ENT_QUOTES, 'UTF-8'); ?>"
               class="<?php if (isset($errors['email'])) { echo 'error'; } ?>">
        <?php if (isset($errors['email'])): ?>
            <span class="error-message"><?php echo htmlspecialchars((string) $errors['email'], ENT_QUOTES, 'UTF-8'); ?></span>
        <?php endif; ?>
    </div>
    
    <div class="form-group">
        <label for="phone">Teléfono</label>
        <input type="tel" id="phone" name="phone"
               value="<?php echo htmlspecialchars((string) ($member['phone'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
    </div>
    
    <div class="form-group">
        <label for="registration_date">Fecha de Inscripción *</label>
        <input type="date" id="registration_date" name="registration_date" required
               value="<?php echo htmlspecialchars((string) $member['registration_date'], ENT_QUOTES, 'UTF-8'); ?>"
               class="<?php if (isset($errors['registration_date'])) { echo 'error'; } ?>">
        <?php if (isset($errors['registration_date'])): ?>
            <span class="error-message"><?php echo htmlspecialchars((string) $errors['registration_date'], ENT_QUOTES, 'UTF-8'); ?></span>
        <?php endif; ?>
    </div>
    
    <div class="form-group">
        <label for="status">Estado *</label>
        <select id="status" name="status" required>
            <option value="active" <?php if ($member['status'] === 'active') { echo 'selected'; } ?>>Activo</option>
            <option value="inactive" <?php if ($member['status'] === 'inactive') { echo 'selected'; } ?>>Inactivo</option>
            <option value="suspended" <?php if ($member['status'] === 'suspended') { echo 'selected'; } ?>>Suspendido</option>
        </select>
    </div>
    
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="/index.php?controller=member&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>




