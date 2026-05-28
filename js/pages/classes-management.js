document.addEventListener('DOMContentLoaded', () => {
  function encodeForAjax(data) {
    return Object.keys(data).map(
      k => encodeURIComponent(k) + '=' + encodeURIComponent(data[k])
    ).join('&')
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
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: encodeForAjax(data)
        });

        if (response.ok) {
          const result = await response.json();
          if (result.success) {
            location.reload();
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
      if (!confirm('Are you sure you want to delete this item?')) return;

      const formData = new FormData(form);
      const data = Object.fromEntries(formData.entries());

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
