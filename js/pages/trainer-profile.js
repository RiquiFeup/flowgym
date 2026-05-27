document.addEventListener('DOMContentLoaded', () => {
  function encodeForAjax(data) {
    return Object.keys(data).map(
      k => encodeURIComponent(k) + '=' + encodeURIComponent(data[k])
    ).join('&')
  }

  const setupAjaxForm = (formClass, successCallback) => {
    const forms = document.querySelectorAll(formClass);
    forms.forEach(form => {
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
              successCallback(form, result);
            } else {
              console.error('Action failed:', result.messages);
            }
          }
        } catch (error) {
          console.error('Error submitting form:', error);
        }
      });
    });
  };

  setupAjaxForm('.trainer-slot-form', (form, result) => {
    const li = form.closest('li');
    if (li) {
        li.innerHTML = `<div class="badge badge--tag">Requested</div>`;
    }
  });

  setupAjaxForm('.trainer-booking-list form[action*="action_cancel_personal_training"]', (form, result) => {
    const li = form.closest('li');
    if (li) li.remove();
  });

  setupAjaxForm('.trainer-inline-actions', (form, result) => {
    const submitter = document.activeElement; 
    const statusVal = submitter && submitter.value ? submitter.value : '';
    const badge = form.closest('tr').querySelector('.badge');
    if (badge && statusVal) {
      badge.textContent = statusVal.charAt(0).toUpperCase() + statusVal.slice(1);
    }
    if (statusVal === 'completed' || statusVal === 'cancelled') {
        form.innerHTML = ''; 
    }
  });

  setupAjaxForm('.trainer-availability-form', (form, result) => {
    form.reset();
    location.reload(); 
  });

  setupAjaxForm('form[action*="action_deactivate_availability"]', (form, result) => {
    const li = form.closest('li');
    if (li) li.remove();
  });

  setupAjaxForm('form[action*="action_manage_personal_training"]', (form, result) => {
    const li = form.closest('li');
    if (li) {
      const submitter = document.activeElement;
      const statusVal = submitter && submitter.value ? submitter.value : '';
      if (statusVal === 'cancelled' || statusVal === 'completed') {
        li.remove();
      } else if (statusVal === 'confirmed') {
        const badge = li.querySelector('.badge');
        if (badge) badge.textContent = 'Confirmed';
        form.innerHTML = `<button type="submit" name="status" value="completed" class="btn small">Complete</button>
                          <button type="submit" name="status" value="cancelled" class="btn outline small">Cancel</button>`;
      }
    }
  });

});
