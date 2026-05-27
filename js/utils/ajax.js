export function setupAjaxForms(selector = '[data-ajax-form]') {
  document.querySelectorAll(selector).forEach((form) => {
    if (form.dataset.ajaxReady === 'true') return;
    form.dataset.ajaxReady = 'true';

    form.addEventListener('submit', async (event) => {
      event.preventDefault();
      await submitAjaxForm(form, event.submitter || null);
    });
  });
}

export async function submitAjaxForm(form, submitter = null) {
  const url = form.dataset.apiUrl || form.action;
  const formData = new FormData(form);

  if (submitter && submitter.name) {
    formData.set(submitter.name, submitter.value);
  }

  setFormBusy(form, true);

  try {
    const response = await fetch(url, {
      method: 'POST',
      body: formData,
      headers: {
        Accept: 'application/json',
        'X-Ajax-Request': 'true',
      },
    });

    const result = await response.json();
    showMessages(result.messages || buildMessage(result));

    if (result.redirect) {
      window.location.href = result.redirect;
      return result;
    }

    const refresh = Array.isArray(result.refresh) && result.refresh.length > 0
      ? result.refresh
      : parseSelectors(form.dataset.refreshSelector || '');

    if (refresh.length > 0) {
      await refreshSelectors(refresh);
      setupAjaxForms();
      document.dispatchEvent(new CustomEvent('ajax:refreshed'));
    }

    if (result.success && form.dataset.ajaxReset === 'true') {
      form.reset();
    }

    return result;
  } catch (error) {
    showMessages([{ type: 'error', text: 'Something went wrong. Please try again.' }]);
    return { success: false, error };
  } finally {
    setFormBusy(form, false);
  }
}

export async function refreshSelectors(selectors) {
  const response = await fetch(window.location.href, {
    headers: { 'X-Ajax-Refresh': 'true' },
  });
  const html = await response.text();
  const doc = new DOMParser().parseFromString(html, 'text/html');

  selectors.forEach((selector) => {
    const fresh = doc.querySelector(selector);
    const current = document.querySelector(selector);
    if (fresh && current) {
      current.replaceWith(fresh);
    }
  });
}

export function showMessages(messages) {
  const host = document.getElementById('messages') || document.querySelector('.admin-messages');
  if (!host || !Array.isArray(messages)) return;

  host.innerHTML = '';
  messages.forEach((message) => {
    const article = document.createElement('article');
    article.className = `message message--${message.type || 'info'}`;
    article.textContent = message.text || message.message || '';
    host.appendChild(article);
  });
}

export function scrollToHashTarget() {
  if (!window.location.hash) return;

  const target = document.querySelector(window.location.hash);
  if (target) {
    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }
}

function setFormBusy(form, busy) {
  form.querySelectorAll('button, input, select, textarea').forEach((control) => {
    if (busy) {
      control.dataset.wasDisabled = control.disabled ? 'true' : 'false';
      control.disabled = true;
    } else if (control.dataset.wasDisabled === 'false') {
      control.disabled = false;
      delete control.dataset.wasDisabled;
    }
  });
}

function buildMessage(result) {
  if (!result.message) return [];
  return [{ type: result.success ? 'success' : 'error', text: result.message }];
}

function parseSelectors(value) {
  return value
    .split(',')
    .map((selector) => selector.trim())
    .filter(Boolean);
}
