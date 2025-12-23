document.querySelectorAll(".reviewForm").forEach(form => {
  form.addEventListener("submit", async (e) => {
    e.preventDefault();
    const movieId = form.dataset.movieId;
    const formData = new FormData(form);
    formData.append("movie_id", movieId);

    const response = await fetch("submit-review.php", {
      method: "POST",
      body: formData
    });

    const result = await response.text();
    document.getElementById(`reviews-${movieId}`).innerHTML = result;
    form.reset();
  });
});
