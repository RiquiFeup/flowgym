document.addEventListener('DOMContentLoaded', function () {
    function encodeForAjax(data) {
        return Object.keys(data).map(function (k) {
            return encodeURIComponent(k) + '=' + encodeURIComponent(data[k]);
        }).join('&');
    }

    function showFlashMessage(type, text) {
        var container = document.getElementById('messages');
        if (!container) return;
        var article = document.createElement('article');
        article.className = 'message message--' + type;
        article.textContent = text;
        container.appendChild(article);
    }

    var saveForm = document.querySelector('form[action*="action_save_equipment"]');
    if (saveForm) {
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

    document.querySelectorAll('form[action*="action_delete_equipment"]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (!confirm('Delete this equipment? This cannot be undone.')) return;

            var btn = form.querySelector('button[type="submit"]');
            if (btn) btn.disabled = true;

            var formData = new FormData(form);
            var data = {};
            formData.forEach(function (value, key) { data[key] = value; });

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: encodeForAjax(data)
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
});
