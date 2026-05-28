import { setupAjaxForms } from '../utils/ajax.js';

initAccountManagementPage();
document.addEventListener('ajax:refreshed', initAccountManagementPage);

function initAccountManagementPage() {
  setupAjaxForms();
  setupAccountRolePanels();
}

function setupAccountRolePanels() {
  const roleSelect = document.getElementById('account-role');
  const panels = document.querySelectorAll('[data-account-panel]');

  if (!(roleSelect instanceof HTMLSelectElement)) {
    return;
  }

  if (roleSelect.dataset.panelsReady === 'true') return;
  roleSelect.dataset.panelsReady = 'true';

  const updatePanels = () => {
    panels.forEach((panel) => {
      panel.hidden = panel.getAttribute('data-account-panel') !== roleSelect.value;
    });
  };

  roleSelect.addEventListener('change', updatePanels);
  updatePanels();
}
