import { showMessages } from '../utils/ajax.js';

document.addEventListener('DOMContentLoaded', () => {
    bindHandlers();
});

function bindHandlers() {
    bindSaveForms();
    bindDeleteForms();
    bindEditLinks();
    bindCancelLinks();
}

function bindSaveForms() {
    document.querySelectorAll('form[action*="action_save_"]').forEach(form => {
        if (form.dataset.ajaxBound) return;
        form.dataset.ajaxBound = 'true';

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = form.querySelector('button[type="submit"]');
            if (btn) btn.disabled = true;

            const data = Object.fromEntries(new FormData(form).entries());

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Ajax-Request': 'true'
                    },
                    body: encodeForAjax(data)
                });

                const result = await response.json();

                if (!result.success) {
                    if (btn) btn.disabled = false;
                    showMessages([{ type: 'error', text: result.error || 'Something went wrong.' }]);
                    return;
                }

                location.reload();
            } catch {
                if (btn) btn.disabled = false;
                showMessages([{ type: 'error', text: 'Network error. Please try again.' }]);
            }
        });
    });
}

function bindDeleteForms() {
    document.querySelectorAll('form[action*="action_delete_"]').forEach(form => {
        if (form.dataset.ajaxBound) return;
        form.dataset.ajaxBound = 'true';

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (!confirm('Are you sure you want to delete this item?')) return;

            const data = Object.fromEntries(new FormData(form).entries());

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Ajax-Request': 'true'
                    },
                    body: encodeForAjax(data)
                });

                const result = await response.json();
                const hasError = result.messages && result.messages.some(m => m.type === 'error');

                showMessages(result.messages || []);

                if (!hasError) {
                    const tr = form.closest('tr');
                    if (tr) {
                        tr.style.transition = 'opacity 0.3s';
                        tr.style.opacity = '0';
                        setTimeout(() => tr.remove(), 300);
                    }
                }
            } catch {
                showMessages([{ type: 'error', text: 'Network error. Please try again.' }]);
            }
        });
    });
}

function bindEditLinks() {
    document.querySelectorAll('a[href*="edit_type="]').forEach(link => {
        if (link.dataset.ajaxBound) return;
        link.dataset.ajaxBound = 'true';
        link.addEventListener('click', e => {
            e.preventDefault();
            loadFormSection(link.href, '#class-type-form-section');
        });
    });

    document.querySelectorAll('a[href*="edit_session="]').forEach(link => {
        if (link.dataset.ajaxBound) return;
        link.dataset.ajaxBound = 'true';
        link.addEventListener('click', e => {
            e.preventDefault();
            loadFormSection(link.href, '#session-form-section');
        });
    });
}

function bindCancelLinks() {
    const classTypeSection = document.getElementById('class-type-form-section');
    if (classTypeSection) {
        classTypeSection.querySelectorAll('a.btn.outline.dark').forEach(link => {
            if (link.dataset.ajaxBound) return;
            link.dataset.ajaxBound = 'true';
            link.addEventListener('click', e => {
                e.preventDefault();
                loadFormSection(link.href, '#class-type-form-section');
            });
        });
    }

    const sessionSection = document.getElementById('session-form-section');
    if (sessionSection) {
        sessionSection.querySelectorAll('a.btn.outline.dark').forEach(link => {
            if (link.dataset.ajaxBound) return;
            link.dataset.ajaxBound = 'true';
            link.addEventListener('click', e => {
                e.preventDefault();
                loadFormSection(link.href, '#session-form-section');
            });
        });
    }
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
                bindHandlers();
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

function encodeForAjax(data) {
    return Object.keys(data).map(
        k => encodeURIComponent(k) + '=' + encodeURIComponent(data[k])
    ).join('&');
}
