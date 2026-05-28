import { setupAjaxForms } from '../utils/ajax.js';
import { setupPasswordToggles } from '../utils/password-toggle.js';

initEditProfilePage();
document.addEventListener('ajax:refreshed', initEditProfilePage);

function initEditProfilePage() {
  setupAjaxForms();
  setupPasswordToggles();
  setupAvatarPreview();
}

function setupAvatarPreview() {
  const avatarUpload = document.getElementById('avatar-upload');
  const avatarImage = document.getElementById('profile-avatar-img');

  if (!(avatarUpload instanceof HTMLInputElement) || !(avatarImage instanceof HTMLImageElement)) {
    return;
  }

  if (avatarUpload.dataset.previewReady === 'true') return;
  avatarUpload.dataset.previewReady = 'true';

  avatarUpload.addEventListener('change', () => {
    const photo = avatarUpload.files?.[0];

    if (photo === undefined) {
      return;
    }

    avatarImage.src = URL.createObjectURL(photo);
  });
}
