document.addEventListener('DOMContentLoaded', () => {
  const searchTitle = document.getElementById('searchTitle');
  const filterGenre = document.getElementById('filterGenre');
  const filterYear = document.getElementById('filterYear');
  const movieGrid = document.getElementById('movieGrid');

  async function loadMovies() {
    const response = await fetch(`../server/search-movies.php?title=${searchTitle.value}&genre=${filterGenre.value}&year=${filterYear.value}`);
    const movies = await response.json();

    movieGrid.innerHTML = movies.map(movie => `
      <div class="movie">
        <img src="../assets/posters/${movie.poster}" alt="${movie.title}">
        <h3>${movie.title}</h3>
        <p>${movie.genre} (${movie.year})</p>
        <p>${movie.description}</p>
        <a href="movie-pdf.php?id=${movie.id}" target="_blank" style="color: #4caf50;">📥 Download PDF</a>

        <form class="review-form" method="POST" action="rate-comment.php">
          <input type="hidden" name="movie_id" value="${movie.id}">

          <label>⭐ Rate this movie:</label>
          <select name="rating" required>
            <option value="">Select</option>
            ${[1, 2, 3, 4, 5].map(i => `<option value="${i}">${i} Star${i > 1 ? 's' : ''}</option>`).join('')}
          </select>

          <label>💬 Your Comment:</label>
          <textarea name="comment" rows="3" placeholder="Your thoughts..." required></textarea>

          <button type="submit">📤 Submit</button>
        </form>
      </div>
    `).join('');
  }

  searchTitle.addEventListener('input', loadMovies);
  filterGenre.addEventListener('change', loadMovies);
  filterYear.addEventListener('change', loadMovies);

  loadMovies(); // initial load
});
