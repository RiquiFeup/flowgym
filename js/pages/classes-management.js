document.addEventListener('DOMContentLoaded', () => {
  function encodeForAjax(data) {
    return Object.keys(data).map(
      k => encodeURIComponent(k) + '=' + encodeURIComponent(data[k])
    ).join('&')
  }

  function showAdminMessages(messages, fallback) {
    const container = document.querySelector('.admin-messages');
    if (!container) return;
    container.innerHTML = '';
    const list = Array.isArray(messages) && messages.length > 0
      ? messages
      : [{ type: 'error', text: fallback || 'Something went wrong.' }];
    list.forEach(message => {
      const article = document.createElement('article');
      article.className = 'message message--' + (message.type || 'error');
      article.textContent = message.text || fallback || 'Something went wrong.';
      container.appendChild(article);
    });
  }

  const saveForms = document.querySelectorAll('form[action*="action_save_"]');
  saveForms.forEach(form => {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const formData = new FormData(form);
      const data = Object.fromEntries(formData.entries());

      try {
        const response = await fetch(form.action, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Ajax-Request': 'true'
          },
          body: encodeForAjax(data)
        });

        if (response.ok) {
          const result = await response.json();
          if (result.success) {
            location.reload();
          } else {
            showAdminMessages(result.messages, result.message);
            if (e.submitter) e.submitter.disabled = false;
          }
        }
      } catch (error) {
        console.error('Error saving:', error);
      }
    });
  });

  const deleteForms = document.querySelectorAll('form[action*="action_delete_"]');
  deleteForms.forEach(form => {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const formData = new FormData(form);
      const data = Object.fromEntries(formData.entries());

      try {
        const response = await fetch(form.action, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Ajax-Request': 'true'
          },
          body: encodeForAjax(data)
        });

        if (response.ok) {
          const result = await response.json();
          if (result.success) {
            const tr = form.closest('tr');
            if (tr) {
              tr.style.opacity = '0';
              setTimeout(() => tr.remove(), 300);
            }
          }
        }
      } catch (error) {
        console.error('Error deleting:', error);
      }
    });
  });
});
