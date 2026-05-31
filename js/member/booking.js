document.addEventListener('DOMContentLoaded', function () {
    bindScheduleEvents();
    bindReviewForm();

    window.addEventListener('popstate', function () {
        loadSchedule(window.location.href);
    });
});

function bindScheduleEvents() {
    var schedule = document.getElementById('schedule');
    if (!schedule) return;

    var filterForm = schedule.querySelector('.filters-bar');
    if (filterForm) {
        filterForm.addEventListener('submit', function (e) {
            e.preventDefault();
            var params = new URLSearchParams(new FormData(filterForm));
            loadSchedule('/pages/member/booking.php?' + params.toString());
        });
    }

    schedule.querySelectorAll('.week-nav a').forEach(function (link) {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            loadSchedule(link.getAttribute('href'));
        });
    });

    schedule.querySelectorAll('a.class-card').forEach(function (card) {
        card.addEventListener('click', function (e) {
            e.preventDefault();
            loadSchedule(card.getAttribute('href'));
        });
    });

    schedule.addEventListener('submit', function (e) {
        var form = e.target;
        var action = form.getAttribute('action') || '';
        var isEnroll = action.indexOf('action_enroll_class') !== -1;
        var isCancel = action.indexOf('action_cancel_enrollment') !== -1;
        if (!isEnroll && !isCancel) return;

        e.preventDefault();
        var btn = form.querySelector('button[type="submit"]');
        if (btn) btn.disabled = true;

        fetch(action, {
            method: 'POST',
            body: new FormData(form),
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (r) { return r.json(); })
        .then(function (json) {
            var data = json.refresh || json;
            if (!json.success && data.status !== 'limit_reached' && data.status !== 'no_active_plan') {
                if (btn) btn.disabled = false;
                showFlashMessage('error', json.error || json.message || 'Something went wrong.');
                return;
            }
            loadSchedule(window.location.href);
        })
        .catch(function () { if (btn) btn.disabled = false; });
    });
}

function loadSchedule(url) {
    var schedule = document.getElementById('schedule');
    if (!schedule) return;

    schedule.style.opacity = '0.5';
    schedule.style.pointerEvents = 'none';

    fetch(url)
        .then(function (r) { return r.text(); })
        .then(function (html) {
            var doc = new DOMParser().parseFromString(html, 'text/html');

            var freshHero = doc.getElementById('booking-hero');
            var currentHero = document.getElementById('booking-hero');
            if (freshHero && currentHero) currentHero.replaceWith(freshHero);

            var fresh = doc.getElementById('schedule');
            if (fresh) {
                schedule.replaceWith(fresh);
                var resolved = new URL(url, window.location.href);
                history.pushState(null, '', resolved.pathname + resolved.search);
                bindScheduleEvents();
                bindReviewForm();
                var strip = document.querySelector('.selection-strip');
                if (strip) strip.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        })
        .catch(function () {
            schedule.style.opacity = '';
            schedule.style.pointerEvents = '';
        });
}

function bindReviewForm() {
    var reviewForm = document.getElementById('review-form');
    if (!reviewForm) return;

    reviewForm.addEventListener('submit', function (e) {
        e.preventDefault();
        var btn = reviewForm.querySelector('.review-submit');
        btn.disabled = true;

        fetch(reviewForm.action, {
            method: 'POST',
            body: new FormData(reviewForm),
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (r) { return r.json(); })
        .then(function (json) {
            if (json.success) {
                var rating = (json.refresh && json.refresh.rating) ? json.refresh.rating : 0;
                var stars = '★'.repeat(rating) + '☆'.repeat(5 - rating);
                var section = document.getElementById('review-section');
                section.innerHTML =
                    '<p class="review-success">' +
                    '<span class="review-success__stars">' + stars + '</span>' +
                    'Review saved!</p>';
                refreshReviewsList();
            } else {
                btn.disabled = false;
                var existing = reviewForm.querySelector('.review-error');
                var err = existing || document.createElement('p');
                err.className = 'review-error';
                err.textContent = json.error || 'Something went wrong.';
                if (!existing) reviewForm.appendChild(err);
            }
        })
        .catch(function () { btn.disabled = false; });
    });
}

function refreshReviewsList() {
    fetch(window.location.href)
        .then(function (r) { return r.text(); })
        .then(function (html) {
            var doc = new DOMParser().parseFromString(html, 'text/html');
            var fresh = doc.querySelector('.selection-strip__all-reviews');
            var current = document.querySelector('.selection-strip__all-reviews');
            if (fresh && current) current.replaceWith(fresh);
        });
}

function showFlashMessage(type, text) {
    var container = document.getElementById('messages');
    if (!container) return;
    var article = document.createElement('article');
    article.className = 'message message--' + type;
    article.textContent = text;
    container.appendChild(article);
}
