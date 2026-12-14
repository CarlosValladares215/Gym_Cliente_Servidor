/**
 * JavaScript - CLIENTE
 *
 * Mejoras progresivas ligeras para SSR:
 * - Sincronización accesible de aria-invalid tras interacción (blur/invalid/input)
 * - Confirmación accesible para acciones destructivas (data-confirm) sin romper SSR
 * - Autocompletado de monto según tipo de membresía en pagos
 * - Cierre suave de alertas de éxito
 *
 * Nota: Toda validación de seguridad y negocio se realiza en el SERVIDOR.
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Autocompletar monto al seleccionar tipo de membresía en Pagos
    const membershipTypeSelect = document.getElementById('membership_type_id');
    const amountInput = document.getElementById('amount');

    if (membershipTypeSelect && amountInput) {
        membershipTypeSelect.addEventListener('change', () => {
            const selectedOption = membershipTypeSelect.options[membershipTypeSelect.selectedIndex];
            const price = selectedOption ? selectedOption.getAttribute('data-price') : null;

            if (price && !amountInput.value) {
                amountInput.value = parseFloat(price).toFixed(2);
            }
        });
    }

    // 2. Auto-ocultar alertas de éxito después de 5 segundos
    const successAlerts = document.querySelectorAll('.alert-success');
    successAlerts.forEach((alertEl) => {
        window.setTimeout(() => {
            alertEl.style.opacity = '0';
            window.setTimeout(() => {
                alertEl.remove();
            }, 400);
        }, 5000);
    });

    // 3. Sincronización de aria-invalid en controles de formulario
    const formFields = document.querySelectorAll('form input, form select, form textarea');
    formFields.forEach((field) => {
        if (field.classList.contains('error')) {
            field.setAttribute('aria-invalid', 'true');
        }

        const syncValidity = () => {
            const invalid = !field.checkValidity();
            field.setAttribute('aria-invalid', invalid ? 'true' : 'false');
            field.classList.toggle('error', invalid);
        };

        field.addEventListener('blur', syncValidity);
        field.addEventListener('invalid', () => {
            field.setAttribute('aria-invalid', 'true');
            field.classList.add('error');
        });
        field.addEventListener('input', () => {
            if (field.getAttribute('aria-invalid') === 'true' && field.checkValidity()) {
                field.setAttribute('aria-invalid', 'false');
                field.classList.remove('error');
            }
        });
        field.addEventListener('change', () => {
            if (field.getAttribute('aria-invalid') === 'true' && field.checkValidity()) {
                field.setAttribute('aria-invalid', 'false');
                field.classList.remove('error');
            }
        });
    });

    // 4. Confirmación accesible mediante data-confirm sin romper SSR
    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('a[data-confirm], button[data-confirm]');
        if (!trigger) {
            return;
        }
        const message = trigger.getAttribute('data-confirm') || '¿Está seguro de realizar esta acción?';
        if (!window.confirm(message)) {
            event.preventDefault();
        }
    });

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) {
            return;
        }
        const message = form.getAttribute('data-confirm');
        if (message && !window.confirm(message)) {
            event.preventDefault();
        }
    });
});
