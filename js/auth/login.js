import { setupPasswordToggles } from '../utils/password-toggle.js';

document.addEventListener('DOMContentLoaded', () => {
  setupPasswordToggles();
  function encodeForAjax(data) {
    return Object.keys(data).map(
      k => encodeURIComponent(k) + '=' + encodeURIComponent(data[k])
    ).join('&')
  }

  function showFlashMessage(type, text) {
    const container = document.querySelector('#messages');
    if (!container) return;

    const article = document.createElement('article');
    article.className = `message message--${type}`;
    article.textContent = text;
    container.appendChild(article);
  }

  const form = document.querySelector('.auth-card form[action*="action_login.php"]');
  if (form) {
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
            const hasSuccess = result.messages && result.messages.some(m => m.type === 'success');
            if (hasSuccess) {
                window.location.href = result.redirect || '/pages/public/home.php';
            } else {
                result.messages.forEach(msg => showFlashMessage(msg.type, msg.text));
            }
          } else if (result.messages) {
            result.messages.forEach(msg => showFlashMessage(msg.type, msg.text));
          } else {
            showFlashMessage('error', result.error || 'Invalid credentials. Please try again.');
          }
        }
      } catch (error) {
        console.error('Error logging in:', error);
      }
    });
  }
});
