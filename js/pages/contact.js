document.addEventListener('DOMContentLoaded', () => {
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

  const form = document.querySelector('.contact-section form');
  if (form) {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const formData = new FormData(form);
      const data = Object.fromEntries(formData.entries());
      const submitBtn = form.querySelector('button[type="submit"]');

      if (submitBtn) submitBtn.disabled = true;

      try {
        const response = await fetch(form.action, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: encodeForAjax(data)
        });

        if (response.ok) {
          const result = await response.json();
          if (result.success && result.messages) {
            result.messages.forEach(msg => showFlashMessage(msg.type, msg.text));
            form.reset();
          }
        }
      } catch (error) {
        console.error('Error submitting contact form:', error);
      } finally {
        if (submitBtn) submitBtn.disabled = false;
      }
    });
  }
});
