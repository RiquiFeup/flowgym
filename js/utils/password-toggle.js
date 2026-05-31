export function setupPasswordToggles() {
  document.querySelectorAll('.form-input-toggle').forEach((toggle) => {
    if (toggle.dataset.toggleReady === 'true') return;
    toggle.dataset.toggleReady = 'true';

    const targetSelector = toggle.dataset.passwordTarget;
    let input = targetSelector ? document.querySelector(targetSelector) : null;

    if (!(input instanceof HTMLInputElement)) {
      input = toggle.closest('.form-input-wrap')?.querySelector('input');
    }

    if (!(input instanceof HTMLInputElement) && toggle.previousElementSibling instanceof HTMLInputElement) {
      input = toggle.previousElementSibling;
    }

    if (!(input instanceof HTMLInputElement)) {
      return;
    }

    const setVisibility = (visible) => {
      input.type = visible ? 'text' : 'password';
      toggle.textContent = visible ? 'Hide' : 'Show';
    };

    toggle.addEventListener('click', () => {
      setVisibility(input.type === 'password');
    });

    input.form?.addEventListener('reset', () => {
      setVisibility(false);
    });
  });
}
