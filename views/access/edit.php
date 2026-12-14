<?php

/**
 * Vista: Editar Registro de Acceso
 */

require_once __DIR__ . '/../layouts/header.php';

$entryRaw = (string) ($accessLog['entry_time'] ?? '');
$entryTs = $entryRaw !== '' ? strtotime(str_replace('T', ' ', $entryRaw)) : false;
$entryValue = $entryTs !== false ? date('Y-m-d\TH:i', $entryTs) : $entryRaw;

$exitRaw = (string) ($accessLog['exit_time'] ?? '');
$exitTs = $exitRaw !== '' ? strtotime(str_replace('T', ' ', $exitRaw)) : false;
$exitValue = $exitTs !== false ? date('Y-m-d\TH:i', $exitTs) : $exitRaw;

$selectedMember = (string) ($accessLog['member_id'] ?? '');
$zoneValue = (string) ($accessLog['access_zone'] ?? '');
$statusValue = (string) ($accessLog['access_status'] ?? 'granted');
$notesValue = (string) ($accessLog['notes'] ?? '');
?>

<section class="page-header">
    <h2>Editar Registro de Acceso</h2>
</section>

<form method="POST" action="/index.php?controller=access&action=update" class="form" novalidate>
    <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $accessLog['id'], ENT_QUOTES, 'UTF-8'); ?>">

    <div class="form-group">
        <label for="member_id">Miembro *</label>
        <select id="member_id"
                name="member_id"
                required
                <?php if (isset($errors['member_id'])): ?>class="error" aria-invalid="true" aria-describedby="member_id-error"<?php endif; ?>>
            <option value="">Seleccione un miembro</option>
            <?php foreach ($members as $member): ?>
                <?php $memberIdStr = (string) $member['id']; ?>
                <option value="<?php echo htmlspecialchars($memberIdStr, ENT_QUOTES, 'UTF-8'); ?>"
                        <?php if ($selectedMember === $memberIdStr): ?>selected<?php endif; ?>>
                    <?php echo htmlspecialchars((string) $member['name'] . ' (' . (string) $member['status'] . ')', ENT_QUOTES, 'UTF-8'); ?>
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
        <label for="entry_time">Fecha y Hora de Entrada *</label>
        <input type="datetime-local"
               id="entry_time"
               name="entry_time"
               required
               value="<?php echo htmlspecialchars($entryValue, ENT_QUOTES, 'UTF-8'); ?>"
               <?php if (isset($errors['entry_time'])): ?>class="error" aria-invalid="true" aria-describedby="entry_time-error"<?php endif; ?>>
        <?php if (isset($errors['entry_time'])): ?>
            <span id="entry_time-error" class="error-message" role="alert">
                <?php echo htmlspecialchars((string) $errors['entry_time'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="exit_time">Fecha y Hora de Salida (Opcional)</label>
        <input type="datetime-local"
               id="exit_time"
               name="exit_time"
               value="<?php echo htmlspecialchars($exitValue, ENT_QUOTES, 'UTF-8'); ?>"
               <?php if (isset($errors['exit_time'])): ?>class="error" aria-invalid="true" aria-describedby="exit_time-error"<?php endif; ?>>
        <?php if (isset($errors['exit_time'])): ?>
            <span id="exit_time-error" class="error-message" role="alert">
                <?php echo htmlspecialchars((string) $errors['exit_time'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="access_zone">Zona de Acceso *</label>
        <input type="text"
               id="access_zone"
               name="access_zone"
               maxlength="50"
               required
               value="<?php echo htmlspecialchars($zoneValue, ENT_QUOTES, 'UTF-8'); ?>"
               <?php if (isset($errors['access_zone'])): ?>class="error" aria-invalid="true" aria-describedby="access_zone-error"<?php endif; ?>>
        <?php if (isset($errors['access_zone'])): ?>
            <span id="access_zone-error" class="error-message" role="alert">
                <?php echo htmlspecialchars((string) $errors['access_zone'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="access_status">Estado de Acceso *</label>
        <select id="access_status"
                name="access_status"
                required
                <?php if (isset($errors['access_status'])): ?>class="error" aria-invalid="true" aria-describedby="access_status-error"<?php endif; ?>>
            <option value="granted" <?php if ($statusValue === 'granted'): ?>selected<?php endif; ?>>
                Permitido (granted)
            </option>
            <option value="denied" <?php if ($statusValue === 'denied'): ?>selected<?php endif; ?>>
                Denegado (denied)
            </option>
        </select>
        <?php if (isset($errors['access_status'])): ?>
            <span id="access_status-error" class="error-message" role="alert">
                <?php echo htmlspecialchars((string) $errors['access_status'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="notes">Notas</label>
        <textarea id="notes"
                  name="notes"
                  rows="3"><?php echo htmlspecialchars($notesValue, ENT_QUOTES, 'UTF-8'); ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="/index.php?controller=access&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
