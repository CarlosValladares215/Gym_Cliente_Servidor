<?php

/**
 * Vista: Crear Rutina de Ejercicios
 */

require_once __DIR__ . '/../layouts/header.php';

$selectedMember = (string) ($_POST['member_id'] ?? '');
$selectedDifficulty = (string) ($_POST['difficulty'] ?? 'beginner');
$selectedStatus = (string) ($_POST['status'] ?? 'active');
?>

<section class="page-header">
    <div>
        <h2>Nueva Rutina de Ejercicios</h2>
        <p>Asigne un plan de entrenamiento estructurado a un miembro.</p>
    </div>
</section>

<form method="POST" action="/index.php?controller=routine&action=store" class="form" novalidate>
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
        <label for="name">Nombre de la Rutina *</label>
        <input type="text" id="name" name="name" required maxlength="150"
               placeholder="Ej. Hipertrofia Tren Superior"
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
        <label for="goal">Objetivo *</label>
        <input type="text" id="goal" name="goal" required maxlength="150"
               placeholder="Ej. Ganancia muscular, pérdida de peso, resistencia"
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

    <div class="form-group">
        <label for="difficulty">Dificultad *</label>
        <select id="difficulty" name="difficulty" required
                <?php if (isset($errors['difficulty'])) : ?>
                    class="error" aria-invalid="true" aria-describedby="difficulty-error"
                <?php endif; ?>>
            <option value="beginner" <?php if ($selectedDifficulty === 'beginner') : ?>selected<?php endif; ?>>
                Principiante
            </option>
            <option value="intermediate" <?php if ($selectedDifficulty === 'intermediate') : ?>selected<?php endif; ?>>
                Intermedio
            </option>
            <option value="advanced" <?php if ($selectedDifficulty === 'advanced') : ?>selected<?php endif; ?>>
                Avanzado
            </option>
        </select>
        <?php if (isset($errors['difficulty'])) : ?>
            <span id="difficulty-error" class="error-message" role="alert">
                <?php echo htmlspecialchars((string) $errors['difficulty'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="days_per_week">Días por Semana (1-7) *</label>
        <input type="number" id="days_per_week" name="days_per_week" required min="1" max="7"
               value="<?php echo htmlspecialchars((string) ($_POST['days_per_week'] ?? '3'), ENT_QUOTES, 'UTF-8'); ?>"
               <?php if (isset($errors['days_per_week'])) : ?>
                   class="error" aria-invalid="true" aria-describedby="days_per_week-error"
               <?php endif; ?>>
        <?php if (isset($errors['days_per_week'])) : ?>
            <span id="days_per_week-error" class="error-message" role="alert">
                <?php echo htmlspecialchars((string) $errors['days_per_week'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
        <?php endif; ?>
    </div>

    <?php $exercisesValue = (string) ($_POST['exercises'] ?? ''); ?>
    <div class="form-group">
        <label for="exercises">Ejercicios (Series y Repeticiones) *</label>
        <textarea id="exercises" name="exercises" rows="6" required
                  placeholder="Ej. Día 1: Press banca 4x10, Remo con barra 4x10..."
                  <?php if (isset($errors['exercises'])) : ?>
                      class="error" aria-invalid="true" aria-describedby="exercises-error"
                  <?php endif; ?>><?php echo htmlspecialchars($exercisesValue, ENT_QUOTES, 'UTF-8'); ?></textarea>
        <?php if (isset($errors['exercises'])) : ?>
            <span id="exercises-error" class="error-message" role="alert">
                <?php echo htmlspecialchars((string) $errors['exercises'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="status">Estado *</label>
        <select id="status" name="status" required
                <?php if (isset($errors['status'])) : ?>
                    class="error" aria-invalid="true" aria-describedby="status-error"
                <?php endif; ?>>
            <option value="active" <?php if ($selectedStatus === 'active') : ?>selected<?php endif; ?>>
                Activa
            </option>
            <option value="paused" <?php if ($selectedStatus === 'paused') : ?>selected<?php endif; ?>>
                Pausada
            </option>
            <option value="completed" <?php if ($selectedStatus === 'completed') : ?>selected<?php endif; ?>>
                Completada
            </option>
        </select>
        <?php if (isset($errors['status'])) : ?>
            <span id="status-error" class="error-message" role="alert">
                <?php echo htmlspecialchars((string) $errors['status'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Guardar Rutina</button>
        <a href="/index.php?controller=routine&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
