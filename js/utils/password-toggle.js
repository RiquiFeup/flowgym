export function setupPasswordToggles() {
  document.querySelectorAll('.form-input-toggle').forEach((toggle) => {
    if (toggle.dataset.toggleReady === 'true') return;
    toggle.dataset.toggleReady = 'true';

    const inputId = toggle.getAttribute('aria-controls');
    const input = inputId === null ? null : document.getElementById(inputId);

    if (!(input instanceof HTMLInputElement)) {
      return;
    }

    const passwordName = toggle.getAttribute('aria-label')?.replace(/^Show /, '') ?? 'password';
    const setVisibility = (visible) => {
      input.type = visible ? 'text' : 'password';
      toggle.textContent = visible ? 'Hide' : 'Show';
      toggle.setAttribute('aria-label', `${visible ? 'Hide' : 'Show'} ${passwordName}`);
    };

    toggle.addEventListener('click', () => {
      setVisibility(input.type === 'password');
    });

    input.form?.addEventListener('reset', () => {
      setVisibility(false);
    });
  });
}
