// Make the local brand assets available to Blade through Vite's manifest.
import.meta.glob('../img/tigo/*.svg');

const form = document.querySelector('[data-tigo-form]');

if (form) {
  const button = form.querySelector('button[type="submit"]');
  const status = document.getElementById('form-status');
  let submitting = false;

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (button.disabled || submitting) return;
    submitting = true;
    button.disabled = true;
    button.textContent = 'Enviando tu solicitud…';
    form.setAttribute('aria-busy', 'true');
    status.textContent = '';
    form.querySelectorAll('.field-error').forEach((el) => { el.textContent = ''; });
    form.querySelectorAll('[aria-invalid]').forEach((el) => el.removeAttribute('aria-invalid'));

    try {
      const response = await fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: { Accept: 'application/json' },
        credentials: 'same-origin',
      });
      const data = response.headers.get('content-type')?.includes('application/json')
        ? await response.json() : {};
      if (response.ok && data.status === true) {
        window.location.assign(data.redirect);
        return;
      }
      if (response.status === 422 && data.errors) {
        Object.entries(data.errors).forEach(([key, messages]) => {
          const error = document.getElementById(`${key}-error`);
          if (error) error.textContent = messages[0];
          form.elements.namedItem(key)?.setAttribute('aria-invalid', 'true');
        });
        form.querySelector('[aria-invalid="true"]')?.focus();
        status.textContent = 'Revisa los campos indicados para continuar.';
      } else if (response.status === 419) {
        status.textContent = 'Tu sesión venció. Recarga la página e inténtalo nuevamente.';
      } else if (response.status === 429) {
        status.textContent = 'Has realizado varios intentos. Espera un minuto antes de volver a enviar.';
      } else {
        status.textContent = data.message || 'No pudimos confirmar tu solicitud. Inténtalo de nuevo en unos minutos.';
      }
    } catch {
      status.textContent = 'No pudimos confirmar el envío. Revisa tu conexión y vuelve a intentarlo.';
    } finally {
      submitting = false;
      button.disabled = false;
      button.textContent = button.dataset.idleLabel;
      form.removeAttribute('aria-busy');
    }
  });
}
