document.addEventListener('DOMContentLoaded', function () {
    var reviewForm = document.getElementById('review-form');
    if (reviewForm) {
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
                    var section = document.getElementById('review-section');
                    var rating = (json.refresh && json.refresh.rating) ? json.refresh.rating : 0;
                    var stars = '★'.repeat(rating) + '☆'.repeat(5 - rating);
                    section.innerHTML =
                        '<p class="review-success">' +
                        '<span class="review-success__stars">' + stars + '</span>' +
                        'Review saved!' +
                        '</p>';
                } else {
                    btn.disabled = false;
                    var err = reviewForm.querySelector('.review-error') || document.createElement('p');
                    err.className = 'review-error';
                    err.textContent = json.error || 'Something went wrong.';
                    reviewForm.appendChild(err);
                }
            })
            .catch(function () { btn.disabled = false; });
        });
    }

    var schedule = document.getElementById('schedule');
    if (!schedule) return;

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
            updateBookingUI(data.status, data.spots_left, data.monthly_used);
        })
        .catch(function () { if (btn) btn.disabled = false; });
    });
});

function showFlashMessage(type, text) {
    var container = document.getElementById('messages');
    if (!container) return;
    var article = document.createElement('article');
    article.className = 'message message--' + type;
    article.textContent = text;
    container.appendChild(article);
}

function updateBookingUI(status, spotsLeft, monthlyUsed) {
    var spotsCount = document.getElementById('spots-count');
    if (spotsCount) {
        if (spotsLeft > 0) {
            spotsCount.textContent = spotsLeft + ' spot' + (spotsLeft !== 1 ? 's' : '');
        } else {
            spotsCount.textContent = 'Full';
        }
    }

    var monthlyUsedEl = document.getElementById('monthly-used');
    if (monthlyUsedEl) monthlyUsedEl.textContent = monthlyUsed;

    var actionsDiv = document.getElementById('booking-actions');
    if (!actionsDiv) return;

    var monthlyLimitRaw = actionsDiv.dataset.monthlyLimit;
    var monthlyLimit = monthlyLimitRaw !== '' ? parseInt(monthlyLimitRaw, 10) : null;

    var limitFill = document.getElementById('limit-fill');
    if (limitFill && monthlyLimit !== null && monthlyLimit > 0) {
        limitFill.value = monthlyUsed;
        if (monthlyUsed >= monthlyLimit) {
            limitFill.classList.add('class-limit-bar__fill--full');
        } else {
            limitFill.classList.remove('class-limit-bar__fill--full');
        }
    }

    actionsDiv.dataset.spotsLeft = spotsLeft;
    actionsDiv.dataset.monthlyUsed = monthlyUsed;

    var atLimit = monthlyLimit !== null && monthlyUsed >= monthlyLimit;
    actionsDiv.dataset.atLimit = atLimit ? '1' : '0';

    var csrf = actionsDiv.dataset.csrf;
    var sessionId = actionsDiv.dataset.sessionId;
    var week = actionsDiv.dataset.week;

    actionsDiv.innerHTML = '';

    if (status === 'enrolled') {
        var enrolledBadge = document.createElement('p');
        enrolledBadge.className = 'enrollment-badge enrollment-badge--enrolled';
        enrolledBadge.textContent = '✓ You’re booked in';
        actionsDiv.appendChild(enrolledBadge);
        actionsDiv.appendChild(makeCancelForm(csrf, sessionId, week, 'Cancel booking'));

    } else if (status === 'waitlist') {
        var waitlistBadge = document.createElement('p');
        waitlistBadge.className = 'enrollment-badge';
        waitlistBadge.textContent = 'On waitlist';
        actionsDiv.appendChild(waitlistBadge);
        actionsDiv.appendChild(makeCancelForm(csrf, sessionId, week, 'Leave waitlist'));

    } else if (status === 'no_active_plan') {
        var planBadge = document.createElement('p');
        planBadge.className = 'enrollment-badge enrollment-badge--limit';
        planBadge.textContent = 'Active plan required.';
        actionsDiv.appendChild(planBadge);
        var planLink = document.createElement('a');
        planLink.href = '../pages/plans.php';
        planLink.className = 'btn outline';
        planLink.textContent = 'Choose a plan';
        actionsDiv.appendChild(planLink);

    } else if (status === 'limit_reached' || (status === 'cancelled' && atLimit)) {
        var limitBadge = document.createElement('p');
        limitBadge.className = 'enrollment-badge enrollment-badge--limit';
        limitBadge.textContent = 'Monthly limit reached.';
        actionsDiv.appendChild(limitBadge);
        var upgradeLink = document.createElement('a');
        upgradeLink.href = '../pages/plans.php';
        upgradeLink.className = 'btn outline';
        upgradeLink.textContent = 'Upgrade to Premium';
        actionsDiv.appendChild(upgradeLink);

    } else if (status === 'cancelled' && spotsLeft > 0) {
        actionsDiv.appendChild(makeEnrollForm(csrf, sessionId, week, 'Book this class', 'btn dark'));

    } else if (status === 'cancelled') {
        actionsDiv.appendChild(makeEnrollForm(csrf, sessionId, week, 'Join waitlist', 'btn outline'));
    }
}

function makeCancelForm(csrf, sessionId, week, label) {
    var form = document.createElement('form');
    form.action = '../actions/action_cancel_enrollment.php';
    form.method = 'post';
    form.appendChild(makeHidden('csrf_token', csrf));
    form.appendChild(makeHidden('session_id', sessionId));
    form.appendChild(makeHidden('week', week));
    var btn = document.createElement('button');
    btn.type = 'submit';
    btn.className = 'btn outline';
    btn.textContent = label;
    form.appendChild(btn);
    return form;
}

function makeEnrollForm(csrf, sessionId, week, label, btnClass) {
    var form = document.createElement('form');
    form.action = '../actions/action_enroll_class.php';
    form.method = 'post';
    form.appendChild(makeHidden('csrf_token', csrf));
    form.appendChild(makeHidden('session_id', sessionId));
    form.appendChild(makeHidden('week', week));
    var btn = document.createElement('button');
    btn.type = 'submit';
    btn.className = btnClass;
    btn.textContent = label;
    form.appendChild(btn);
    return form;
}

function makeHidden(name, value) {
    var input = document.createElement('input');
    input.type = 'hidden';
    input.name = name;
    input.value = value;
    return input;
}
