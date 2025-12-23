document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.movie').forEach(movie => {
    const movieId = movie.dataset.movieId;
    const reviewsContainer = movie.querySelector(`#reviews-${movieId}`);

    fetch(`server/get-reviews.php?movie_id=${movieId}`)
      .then(res => res.json())
      .then(reviews => {
        if (reviews.length === 0) {
          reviewsContainer.innerHTML = '💬 No comments yet.';
        } else {
          reviewsContainer.innerHTML = reviews.map(r => `
            <div style="text-align:left; margin-top:10px; border-top:1px solid #333; padding-top:5px;">
              <strong>${r.username}</strong> (${r.rating}⭐):<br>
              ${r.comment}
              <div style="font-size:12px; color: #888;">${r.created_at}</div>
            </div>
          `).join('');
        }
      });
  });
});
