document.addEventListener('DOMContentLoaded', () => {
  const tbody = document.querySelector('.mgmt-table tbody');
  
  if (!tbody) return;

  async function fetchLiveMessages() {
    try {
      const response = await fetch('../api/api_messages.php', {
        headers: {
          'X-Requested-With': 'XMLHttpRequest'
        }
      });

      if (response.ok) {
        const messages = await response.json();
        
        tbody.innerHTML = '';
        
        if (messages.length === 0) {
          tbody.innerHTML = `<tr><td colspan="5" class="table-empty-state">No messages found.</td></tr>`;
          return;
        }

        messages.forEach(msg => {
          const tr = document.createElement('tr');
          
          const tdDate = document.createElement('td');
          tdDate.className = 'cell-date';

          const d = new Date(msg.created_at);
          const f = (n) => n.toString().padStart(2, '0');
          tdDate.textContent = `${d.getFullYear()}-${f(d.getMonth()+1)}-${f(d.getDate())} ${f(d.getHours())}:${f(d.getMinutes())}`;
          tr.appendChild(tdDate);

          const tdName = document.createElement('td');
          tdName.textContent = msg.name;
          tr.appendChild(tdName);

          const tdEmail = document.createElement('td');
          const aEmail = document.createElement('a');
          aEmail.href = `mailto:${msg.email}`;
          aEmail.textContent = msg.email;
          tdEmail.appendChild(aEmail);
          tr.appendChild(tdEmail);

          const tdSubj = document.createElement('td');
          tdSubj.textContent = msg.subject || '-';
          tr.appendChild(tdSubj);

          const tdMsg = document.createElement('td');
          tdMsg.className = 'cell-message';
          tdMsg.innerHTML = msg.message.replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/\n/g, "<br>");
          tr.appendChild(tdMsg);

          tbody.appendChild(tr);
        });
      }
    } catch (error) {
      console.error('Error fetching live messages:', error);
    }
  }

  setInterval(fetchLiveMessages, 30000);
});
