import { scrollToHashTarget, setupAjaxForms } from '../utils/ajax.js';

initTrainerProfilePage();
document.addEventListener('ajax:refreshed', initTrainerProfilePage);

function initTrainerProfilePage() {
  setupAjaxForms();
  scrollToHashTarget();

  document.querySelectorAll('.trainer-view-link').forEach((link) => {
    if (link.dataset.scrollReady === 'true') return;
    link.dataset.scrollReady = 'true';

    link.addEventListener('click', () => {
      window.setTimeout(scrollToHashTarget, 100);
    });
  });
}
