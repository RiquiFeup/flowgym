document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('review-form');
    if (!form) return;

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const btn = form.querySelector('.review-submit');
        btn.disabled = true;

        fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (r) { return r.json(); })
        .then(function (json) {
            if (json.success) {
                const section = document.getElementById('review-section');
                const stars   = '★'.repeat(json.rating) + '☆'.repeat(5 - json.rating);
                section.innerHTML =
                    '<p class="review-success">' +
                    '<span class="review-success__stars">' + stars + '</span>' +
                    'Review saved!' +
                    '</p>';
            } else {
                btn.disabled = false;
                const err = form.querySelector('.review-error') || document.createElement('p');
                err.className = 'review-error';
                err.textContent = json.error || 'Something went wrong.';
                form.appendChild(err);
            }
        })
        .catch(function () {
            btn.disabled = false;
        });
    });
});
