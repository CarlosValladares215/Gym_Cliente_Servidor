<?php

/**
 * Vista: Crear Servicio
 *
 * Formulario para registrar un nuevo servicio del gimnasio.
 */

require_once __DIR__ . '/../layouts/header.php';
$selectedStatus = isset($_POST['status']) ? (string) $_POST['status'] : 'active';
?>

<section class="page-header">
    <h2>Nuevo Servicio</h2>
</section>

<form method="POST" action="/index.php?controller=service&action=store" class="form" novalidate>
    <div class="form-group">
        <label for="name">Nombre *</label>
        <input type="text"
               id="name"
               name="name"
               required
               value="<?php echo htmlspecialchars((string) ($_POST['name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
               <?php if (isset($errors['name'])): ?>
               class="error" aria-invalid="true" aria-describedby="name-error"
               <?php endif; ?>>
        <?php if (isset($errors['name'])): ?>
            <span id="name-error" class="error-message" role="alert">
                <?php echo htmlspecialchars((string) $errors['name'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="category">Categoría *</label>
        <input type="text"
               id="category"
               name="category"
               required
               placeholder="Ej. Entrenamiento Personal, Nutrición, Spa"
               value="<?php echo htmlspecialchars((string) ($_POST['category'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
               <?php if (isset($errors['category'])): ?>
               class="error" aria-invalid="true" aria-describedby="category-error"
               <?php endif; ?>>
        <?php if (isset($errors['category'])): ?>
            <span id="category-error" class="error-message" role="alert">
                <?php echo htmlspecialchars((string) $errors['category'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="price">Precio *</label>
        <input type="number"
               id="price"
               name="price"
               step="0.01"
               min="0"
               required
               value="<?php echo htmlspecialchars((string) ($_POST['price'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
               <?php if (isset($errors['price'])): ?>
               class="error" aria-invalid="true" aria-describedby="price-error"
               <?php endif; ?>>
        <?php if (isset($errors['price'])): ?>
            <span id="price-error" class="error-message" role="alert">
                <?php echo htmlspecialchars((string) $errors['price'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="duration_minutes">Duración (minutos) *</label>
        <input type="number"
               id="duration_minutes"
               name="duration_minutes"
               min="1"
               step="1"
               required
               value="<?php echo htmlspecialchars((string) ($_POST['duration_minutes'] ?? '60'), ENT_QUOTES, 'UTF-8'); ?>"
               <?php if (isset($errors['duration_minutes'])): ?>
               class="error" aria-invalid="true" aria-describedby="duration_minutes-error"
               <?php endif; ?>>
        <?php if (isset($errors['duration_minutes'])): ?>
            <span id="duration_minutes-error" class="error-message" role="alert">
                <?php echo htmlspecialchars((string) $errors['duration_minutes'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="description">Descripción</label>
        <textarea id="description" name="description" rows="3"><?php echo htmlspecialchars((string) ($_POST['description'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
    </div>

    <div class="form-group">
        <label for="status">Estado *</label>
        <select id="status"
                name="status"
                required
                <?php if (isset($errors['status'])): ?>
                class="error" aria-invalid="true" aria-describedby="status-error"
                <?php endif; ?>>
            <option value="active" <?php if ($selectedStatus === 'active'): ?>selected<?php endif; ?>>Activo</option>
            <option value="inactive" <?php if ($selectedStatus === 'inactive'): ?>selected<?php endif; ?>>Inactivo</option>
        </select>
        <?php if (isset($errors['status'])): ?>
            <span id="status-error" class="error-message" role="alert">
                <?php echo htmlspecialchars((string) $errors['status'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="/index.php?controller=service&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
