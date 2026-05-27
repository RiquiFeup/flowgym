document.querySelectorAll('.form-input-toggle').forEach((toggle) => {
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

const avatarUpload = document.getElementById('avatar-upload');
const avatarImage = document.getElementById('profile-avatar-img');

if (avatarUpload instanceof HTMLInputElement && avatarImage instanceof HTMLImageElement) {
  avatarUpload.addEventListener('change', () => {
    const photo = avatarUpload.files?.[0];

    if (photo === undefined) {
      return;
    }

    avatarImage.src = URL.createObjectURL(photo);
  });
}
