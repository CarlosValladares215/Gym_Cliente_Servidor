<?php

/**
 * Vista: Crear Plan de Alimentación - Dieta Semanal
 */

require_once __DIR__ . '/../layouts/header.php';

$selectedMember = (string) ($_POST['member_id'] ?? '');
$selectedStatus = (string) ($_POST['status'] ?? 'active');

$weekDays = [
    'monday_menu' => 'Menú Lunes',
    'tuesday_menu' => 'Menú Martes',
    'wednesday_menu' => 'Menú Miércoles',
    'thursday_menu' => 'Menú Jueves',
    'friday_menu' => 'Menú Viernes',
    'saturday_menu' => 'Menú Sábado',
    'sunday_menu' => 'Menú Domingo',
];
?>

<section class="page-header">
    <div>
        <h2>Nuevo Plan de Dieta Semanal</h2>
        <p>Configure el objetivo nutricional, calorías diarias y el menú de los 7 días.</p>
    </div>
</section>

<form method="POST" action="/index.php?controller=diet&action=store" class="form" novalidate>
    <div class="form-group">
        <label for="member_id">Miembro *</label>
        <select id="member_id" name="member_id" required
                <?php if (isset($errors['member_id'])) : ?>
                    class="error" aria-invalid="true" aria-describedby="member_id-error"
                <?php endif; ?>>
            <option value="">Seleccione un miembro</option>
            <?php foreach ($members as $member) : ?>
                <option value="<?php echo htmlspecialchars((string) $member['id'], ENT_QUOTES, 'UTF-8'); ?>"
                        <?php if ($selectedMember === (string) $member['id']) : ?>selected<?php endif; ?>>
                    <?php echo htmlspecialchars((string) $member['name'], ENT_QUOTES, 'UTF-8'); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['member_id'])) : ?>
            <span id="member_id-error" class="error-message" role="alert">
                <?php echo htmlspecialchars((string) $errors['member_id'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="name">Nombre del Plan *</label>
        <input type="text" id="name" name="name" required maxlength="150"
               placeholder="Ej. Plan Definición 2000 kcal"
               value="<?php echo htmlspecialchars((string) ($_POST['name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
               <?php if (isset($errors['name'])) : ?>
                   class="error" aria-invalid="true" aria-describedby="name-error"
               <?php endif; ?>>
        <?php if (isset($errors['name'])) : ?>
            <span id="name-error" class="error-message" role="alert">
                <?php echo htmlspecialchars((string) $errors['name'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="goal">Objetivo Nutricional *</label>
        <input type="text" id="goal" name="goal" required maxlength="150"
               placeholder="Ej. Déficit calórico, volumen limpio, mantenimiento"
               value="<?php echo htmlspecialchars((string) ($_POST['goal'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
               <?php if (isset($errors['goal'])) : ?>
                   class="error" aria-invalid="true" aria-describedby="goal-error"
               <?php endif; ?>>
        <?php if (isset($errors['goal'])) : ?>
            <span id="goal-error" class="error-message" role="alert">
                <?php echo htmlspecialchars((string) $errors['goal'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
        <?php endif; ?>
    </div>

    <?php $caloriesValue = (string) ($_POST['daily_calories'] ?? '2000'); ?>
    <div class="form-group">
        <label for="daily_calories">Calorías Diarias (kcal) *</label>
        <input type="number" id="daily_calories" name="daily_calories" required min="1"
               placeholder="Ej. 2200"
               value="<?php echo htmlspecialchars($caloriesValue, ENT_QUOTES, 'UTF-8'); ?>"
               <?php if (isset($errors['daily_calories'])) : ?>
                   class="error" aria-invalid="true" aria-describedby="daily_calories-error"
               <?php endif; ?>>
        <?php if (isset($errors['daily_calories'])) : ?>
            <span id="daily_calories-error" class="error-message" role="alert">
                <?php echo htmlspecialchars((string) $errors['daily_calories'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
        <?php endif; ?>
    </div>

    <?php foreach ($weekDays as $field => $label) : ?>
        <?php
        $fieldId = (string) $field;
        $errorId = $fieldId . '-error';
        $fieldValue = (string) ($_POST[$fieldId] ?? '');
        ?>
        <div class="form-group">
            <label for="<?php echo htmlspecialchars($fieldId, ENT_QUOTES, 'UTF-8'); ?>">
                <?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?> *
            </label>
            <textarea id="<?php echo htmlspecialchars($fieldId, ENT_QUOTES, 'UTF-8'); ?>"
                      name="<?php echo htmlspecialchars($fieldId, ENT_QUOTES, 'UTF-8'); ?>"
                      rows="3" required
                      placeholder="Desayuno, Almuerzo, Cena y Snacks"
                      <?php if (isset($errors[$fieldId])) : ?>
                          class="error" aria-invalid="true"
                          aria-describedby="<?php echo htmlspecialchars($errorId, ENT_QUOTES, 'UTF-8'); ?>"
                      <?php endif; ?>><?php echo htmlspecialchars($fieldValue, ENT_QUOTES, 'UTF-8'); ?></textarea>
            <?php if (isset($errors[$fieldId])) : ?>
                <span id="<?php echo htmlspecialchars($errorId, ENT_QUOTES, 'UTF-8'); ?>"
                      class="error-message" role="alert">
                    <?php echo htmlspecialchars((string) $errors[$fieldId], ENT_QUOTES, 'UTF-8'); ?>
                </span>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

    <?php $notesValue = (string) ($_POST['notes'] ?? ''); ?>
    <div class="form-group">
        <label for="notes">Notas y Recomendaciones</label>
        <textarea id="notes" name="notes" rows="3"
                  placeholder="Hidratación, suplementación o alergias"><?php
                    echo htmlspecialchars($notesValue, ENT_QUOTES, 'UTF-8');
                    ?></textarea>
    </div>

    <div class="form-group">
        <label for="status">Estado *</label>
        <select id="status" name="status" required
                <?php if (isset($errors['status'])) : ?>
                    class="error" aria-invalid="true" aria-describedby="status-error"
                <?php endif; ?>>
            <option value="active" <?php if ($selectedStatus === 'active') : ?>selected<?php endif; ?>>
                Activo
            </option>
            <option value="inactive" <?php if ($selectedStatus === 'inactive') : ?>selected<?php endif; ?>>
                Inactivo
            </option>
        </select>
        <?php if (isset($errors['status'])) : ?>
            <span id="status-error" class="error-message" role="alert">
                <?php echo htmlspecialchars((string) $errors['status'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Guardar Plan de Dieta</button>
        <a href="/index.php?controller=diet&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
