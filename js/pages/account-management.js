import { setupAjaxForms } from '../utils/ajax.js';

initAccountManagementPage();
document.addEventListener('ajax:refreshed', initAccountManagementPage);

function initAccountManagementPage() {
    setupAjaxForms();
    setupAccountRolePanels();
    bindEditLinks();
    bindCancelLinks();
}

function setupAccountRolePanels() {
    const roleSelect = document.getElementById('account-role');
    const panels = document.querySelectorAll('[data-account-panel]');

    if (!(roleSelect instanceof HTMLSelectElement)) return;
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

function bindEditLinks() {
    document.querySelectorAll('a[href*="account-management.php?edit="]').forEach(link => {
        if (link.dataset.ajaxBound) return;
        link.dataset.ajaxBound = 'true';
        link.addEventListener('click', e => {
            e.preventDefault();
            loadFormSection(link.href, '#account-form-section');
        });
    });
}

function bindCancelLinks() {
    const section = document.getElementById('account-form-section');
    if (!section) return;
    section.querySelectorAll('a.btn.small.outline.dark').forEach(link => {
        if (link.dataset.ajaxBound) return;
        link.dataset.ajaxBound = 'true';
        link.addEventListener('click', e => {
            e.preventDefault();
            loadFormSection(link.href, '#account-form-section');
        });
    });
}

function loadFormSection(url, sectionId) {
    const current = document.querySelector(sectionId);
    if (current) {
        current.style.opacity = '0.5';
        current.style.pointerEvents = 'none';
    }

    fetch(url)
        .then(r => r.text())
        .then(html => {
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const fresh = doc.querySelector(sectionId);
            const cur = document.querySelector(sectionId);
            if (fresh && cur) {
                cur.replaceWith(fresh);
                initAccountManagementPage();
                document.querySelector(sectionId).scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        })
        .catch(() => {
            if (current) {
                current.style.opacity = '';
                current.style.pointerEvents = '';
            }
        });
}
