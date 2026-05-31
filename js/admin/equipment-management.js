document.addEventListener('DOMContentLoaded', function () {
    bindHandlers();
});

function bindHandlers() {
    bindSaveForm();
    bindDeleteForms();
    bindEditLinks();
    bindCancelLinks();
}

function showFlashMessage(type, text) {
    var container = document.getElementById('messages') || document.querySelector('.admin-messages');
    if (!container) return;
    var article = document.createElement('article');
    article.className = 'message message--' + type;
    article.textContent = text;
    container.appendChild(article);
}

function bindSaveForm() {
    var saveForm = document.querySelector('#equipment-form-section form[action*="action_save_equipment"]');
    if (!saveForm || saveForm.dataset.ajaxBound) return;
    saveForm.dataset.ajaxBound = 'true';

    saveForm.addEventListener('submit', function (e) {
        e.preventDefault();
        var btn = saveForm.querySelector('button[type="submit"]');
        if (btn) btn.disabled = true;

        fetch(saveForm.action, {
            method: 'POST',
            body: new FormData(saveForm),
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (r) { return r.json(); })
        .then(function (json) {
            if (json.success) {
                location.reload();
            } else {
                if (btn) btn.disabled = false;
                showFlashMessage('error', json.error || 'Something went wrong.');
            }
        })
        .catch(function () {
            if (btn) btn.disabled = false;
            showFlashMessage('error', 'Network error. Please try again.');
        });
    });
}

function bindDeleteForms() {
    document.querySelectorAll('form[action*="action_delete_equipment"]').forEach(function (form) {
        if (form.dataset.ajaxBound) return;
        form.dataset.ajaxBound = 'true';

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var btn = form.querySelector('button[type="submit"]');
            if (btn) btn.disabled = true;

            var data = {};
            new FormData(form).forEach(function (value, key) { data[key] = value; });

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: Object.keys(data).map(k => encodeURIComponent(k) + '=' + encodeURIComponent(data[k])).join('&')
            })
            .then(function (r) { return r.json(); })
            .then(function (json) {
                if (json.success) {
                    var row = form.closest('tr');
                    if (row) {
                        row.style.transition = 'opacity 0.3s';
                        row.style.opacity = '0';
                        setTimeout(function () { row.remove(); }, 300);
                    }
                } else {
                    if (btn) btn.disabled = false;
                    showFlashMessage('error', json.error || 'Could not delete equipment.');
                }
            })
            .catch(function () {
                if (btn) btn.disabled = false;
                showFlashMessage('error', 'Network error. Please try again.');
            });
        });
    });
}

function bindEditLinks() {
    document.querySelectorAll('a[href*="equipment-management.php?edit="]').forEach(function (link) {
        if (link.dataset.ajaxBound) return;
        link.dataset.ajaxBound = 'true';

        link.addEventListener('click', function (e) {
            e.preventDefault();
            loadFormSection(link.href, '#equipment-form-section');
        });
    });
}

function bindCancelLinks() {
    var section = document.getElementById('equipment-form-section');
    if (!section) return;

    section.querySelectorAll('a.btn.outline.dark').forEach(function (link) {
        if (link.dataset.ajaxBound) return;
        link.dataset.ajaxBound = 'true';

        link.addEventListener('click', function (e) {
            e.preventDefault();
            loadFormSection(link.href, '#equipment-form-section');
        });
    });
}

function loadFormSection(url, sectionId) {
    var current = document.querySelector(sectionId);
    if (current) {
        current.style.opacity = '0.5';
        current.style.pointerEvents = 'none';
    }

    fetch(url)
        .then(function (r) { return r.text(); })
        .then(function (html) {
            var doc = new DOMParser().parseFromString(html, 'text/html');
            var fresh = doc.querySelector(sectionId);
            var cur = document.querySelector(sectionId);
            if (fresh && cur) {
                cur.replaceWith(fresh);
                bindHandlers();
                document.querySelector(sectionId).scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        })
        .catch(function () {
            if (current) {
                current.style.opacity = '';
                current.style.pointerEvents = '';
            }
        });
}
