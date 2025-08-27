// === HTML для сортировки (добавьте в ваш HTML-файл над таблицей) ===
// <div class="sort-controls" style="margin-bottom: 15px;">
//   <label for="sort-select" class="sort-label">Сортировать по:</label>
//   <select class="sort-select">
//     <option value="title">Названию</option>
//     <option value="genre">Жанру</option>
//     <option value="releaseYear">Году выпуска</option>
//   </select>
//   <button type="button" class="sort-btn sort-asc">По возрастанию</button>
//   <button type="button" class="sort-btn sort-desc">По убыванию</button>
// </div>

let currentSortField = 'title';
let currentSortOrder = 'asc';

// Навешиваем обработчики на элементы сортировки (если они есть на странице)
window.addEventListener('DOMContentLoaded', function() {
  const sortSelect = document.querySelector('.sort-select');
  const sortAscBtn = document.querySelector('.sort-asc');
  const sortDescBtn = document.querySelector('.sort-desc');

  if (sortSelect) {
    sortSelect.addEventListener('change', function() {
      currentSortField = this.value;
      renderTable();
    });
  }
  if (sortAscBtn) {
    sortAscBtn.addEventListener('click', function() {
      currentSortOrder = 'asc';
      renderTable();
    });
  }
  if (sortDescBtn) {
    sortDescBtn.addEventListener('click', function() {
      currentSortOrder = 'desc';
      renderTable();
    });
  }
});

function renderTable() {
  let films = JSON.parse(localStorage.getItem('films')) || [];

  // --- Сортировка фильмов ---
  films.sort((a, b) => {
    let valA = a[currentSortField];
    let valB = b[currentSortField];
    if (currentSortField === 'releaseYear') {
      valA = Number(valA);
      valB = Number(valB);
    } else {
      valA = valA.toString().toLowerCase();
      valB = valB.toString().toLowerCase();
    }
    if (valA < valB) return currentSortOrder === 'asc' ? -1 : 1;
    if (valA > valB) return currentSortOrder === 'asc' ? 1 : -1;
    return 0;
  });

  const filmTableBody = document.querySelector('#film-tbody');
  filmTableBody.innerHTML = "";

  films.forEach((film, index) => {
    const row = document.createElement('tr');
    row.innerHTML = `
      <td>${film.title}</td>
      <td>${film.genre}</td>
      <td>${film.releaseYear}</td>
      <td>${film.isWatched ? "Да" : "Нет"}</td>
    `;

    // Кнопка редактирования
    const btnEdit = document.createElement('button');
    btnEdit.textContent = 'Редактировать';
    btnEdit.classList.add('edit');
    btnEdit.addEventListener('click', () => {
      indexFilmEl = index;
      document.querySelector('#title').value = film.title;
      document.querySelector('#genre').value = film.genre;
      document.querySelector('#releaseYear').value = film.releaseYear;
      document.querySelector('#isWatched').checked = film.isWatched;

      // Меняем цвет полей
      const inputFields = document.querySelectorAll('#film-form input');
      inputFields.forEach(field => {
        field.style.borderColor = 'purple';
        field.style.backgroundColor = '#f4f4f4';
        field.onfocus = null;
        field.onfocus = function() {
          field.style.borderColor = '';
          field.style.backgroundColor = '';
          field.onfocus = null;
        };
      });
    });

    // Кнопка удаления
    const btnDelete = document.createElement('button');
    btnDelete.textContent = 'Удалить';
    btnDelete.classList.add('delete');
    btnDelete.addEventListener('click', () => {
      deleteFilmById(film.id);
    });

    // Ячейка для кнопок
    const buttonsCell = document.createElement('td');
    buttonsCell.appendChild(btnEdit);
    buttonsCell.appendChild(btnDelete);
    row.appendChild(buttonsCell);

    filmTableBody.appendChild(row);
  });
}
