<?php

/**
 * Vista: Crear Producto del Gimnasio
 */

require_once __DIR__ . '/../layouts/header.php';

$skuValue = (string) ($_POST['sku'] ?? '');
$nameValue = (string) ($_POST['name'] ?? '');
$categoryValue = (string) ($_POST['category'] ?? '');
$priceValue = (string) ($_POST['price'] ?? '');
$stockValue = (string) ($_POST['stock'] ?? '0');
$descriptionValue = (string) ($_POST['description'] ?? '');
$statusValue = (string) ($_POST['status'] ?? 'available');
?>

<section class="page-header">
    <h2>Nuevo Producto</h2>
</section>

<form method="POST" action="/index.php?controller=product&action=store" class="form" novalidate>
    <div class="form-group">
        <label for="sku">SKU *</label>
        <input type="text"
               id="sku"
               name="sku"
               maxlength="50"
               required
               placeholder="Ej. SUP-001"
               value="<?php echo htmlspecialchars($skuValue, ENT_QUOTES, 'UTF-8'); ?>"
               <?php if (isset($errors['sku'])): ?>class="error" aria-invalid="true" aria-describedby="sku-error"<?php endif; ?>>
        <?php if (isset($errors['sku'])): ?>
            <span id="sku-error" class="error-message" role="alert">
                <?php echo htmlspecialchars((string) $errors['sku'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="name">Nombre *</label>
        <input type="text"
               id="name"
               name="name"
               maxlength="150"
               required
               placeholder="Ej. Proteína Whey 2kg"
               value="<?php echo htmlspecialchars($nameValue, ENT_QUOTES, 'UTF-8'); ?>"
               <?php if (isset($errors['name'])): ?>class="error" aria-invalid="true" aria-describedby="name-error"<?php endif; ?>>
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
               maxlength="100"
               required
               placeholder="Ej. Suplementos, Accesorios, Bebidas"
               value="<?php echo htmlspecialchars($categoryValue, ENT_QUOTES, 'UTF-8'); ?>"
               <?php if (isset($errors['category'])): ?>class="error" aria-invalid="true" aria-describedby="category-error"<?php endif; ?>>
        <?php if (isset($errors['category'])): ?>
            <span id="category-error" class="error-message" role="alert">
                <?php echo htmlspecialchars((string) $errors['category'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="price">Precio ($) *</label>
        <input type="number"
               id="price"
               name="price"
               step="0.01"
               min="0"
               required
               value="<?php echo htmlspecialchars($priceValue, ENT_QUOTES, 'UTF-8'); ?>"
               <?php if (isset($errors['price'])): ?>class="error" aria-invalid="true" aria-describedby="price-error"<?php endif; ?>>
        <?php if (isset($errors['price'])): ?>
            <span id="price-error" class="error-message" role="alert">
                <?php echo htmlspecialchars((string) $errors['price'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="stock">Stock *</label>
        <input type="number"
               id="stock"
               name="stock"
               step="1"
               min="0"
               required
               value="<?php echo htmlspecialchars($stockValue, ENT_QUOTES, 'UTF-8'); ?>"
               <?php if (isset($errors['stock'])): ?>class="error" aria-invalid="true" aria-describedby="stock-error"<?php endif; ?>>
        <?php if (isset($errors['stock'])): ?>
            <span id="stock-error" class="error-message" role="alert">
                <?php echo htmlspecialchars((string) $errors['stock'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="status">Estado *</label>
        <select id="status"
                name="status"
                required
                <?php if (isset($errors['status'])): ?>class="error" aria-invalid="true" aria-describedby="status-error"<?php endif; ?>>
            <option value="available" <?php if ($statusValue === 'available'): ?>selected<?php endif; ?>>
                Disponible (available)
            </option>
            <option value="out_of_stock" <?php if ($statusValue === 'out_of_stock'): ?>selected<?php endif; ?>>
                Agotado (out_of_stock)
            </option>
            <option value="discontinued" <?php if ($statusValue === 'discontinued'): ?>selected<?php endif; ?>>
                Descontinuado (discontinued)
            </option>
        </select>
        <?php if (isset($errors['status'])): ?>
            <span id="status-error" class="error-message" role="alert">
                <?php echo htmlspecialchars((string) $errors['status'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="description">Descripción</label>
        <textarea id="description"
                  name="description"
                  rows="3"
                  placeholder="Descripción del producto (opcional)"><?php echo htmlspecialchars($descriptionValue, ENT_QUOTES, 'UTF-8'); ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="/index.php?controller=product&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
