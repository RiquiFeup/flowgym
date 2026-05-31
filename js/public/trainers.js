document.addEventListener('DOMContentLoaded', () => {
  const form = document.querySelector('.trainers-filters');

  if (!form) return;

  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const searchInput    = document.querySelector('#filter-search');
    const specialtySelect = document.querySelector('#filter-specialty');
    const searchVal    = searchInput    ? searchInput.value    : '';
    const specialtyVal = specialtySelect ? specialtySelect.value : 'all';

    try {
      const response = await fetch(
        `/api/api_trainers.php?search=${encodeURIComponent(searchVal)}&specialty=${encodeURIComponent(specialtyVal)}`
      );
      if (!response.ok) throw new Error('Network response was not ok');

      const trainers = await response.json();
      const grid = document.querySelector('.trainers-grid');

      if (!grid) return;
      grid.innerHTML = '';

      for (const trainer of trainers) {
        const li = document.createElement('li');

        const article = document.createElement('article');
        article.className = 'trainer-card card card--bare';

        const a = document.createElement('a');
        a.href = `/pages/trainer/trainer_profile.php?id=${trainer.id}`;

        const figure = document.createElement('figure');
        figure.className = 'trainer-card__figure card--media';

        const img = document.createElement('img');
        img.src = trainer.photo ? `/assets/${trainer.photo}` : '/assets/profile-avatar.png';
        img.alt = `Photo of ${trainer.name}`;
        img.className = 'trainer-card__img';

        const span = document.createElement('span');
        span.className = 'badge badge--overlay badge--trainer trainer-card__badge';
        span.textContent = trainer.name;

        figure.appendChild(img);
        figure.appendChild(span);
        a.appendChild(figure);
        article.appendChild(a);
        li.appendChild(article);
        grid.appendChild(li);
      }
    } catch (error) {
      console.error('Error fetching trainers:', error);
    }
  });
});
