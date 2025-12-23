<?php
session_start();
require_once '../includes/db.php';

// Check if the user is logged in
$isLoggedIn = isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html>
<head>
  <title>CineScope – Movie Library</title>
  <style>
    body {
      background-color: #121212;
      color: white;
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 20px;
    }

    h1 {
      text-align: center;
      margin-bottom: 10px;
    }

    .filters {
      text-align: center;
      margin-bottom: 25px;
    }

    .filters input,
    .filters select {
      padding: 8px;
      border-radius: 6px;
      margin: 0 6px 10px;
      border: none;
      width: 200px;
    }

    .movie-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap: 20px;
      max-width: 1200px;
      margin: auto;
    }

    .movie {
      background-color: #1e1e1e;
      padding: 15px;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0,0,0,0.5);
      text-align: center;
    }

    .movie img {
      width: 100%;
      height: 300px;
      object-fit: cover;
      border-radius: 8px;
      margin-bottom: 10px;
    }

    .movie h3 {
      margin: 10px 0 5px;
      font-size: 20px;
    }

    .movie p {
      font-size: 14px;
      color: #ccc;
      margin: 4px 0;
    }

    .meta {
      font-size: 13px;
      color: #aaa;
      margin-top: 8px;
    }

    .download-btn {
      display: inline-block;
      margin-top: 10px;
      padding: 6px 12px;
      background-color: #4caf50;
      color: white;
      text-decoration: none;
      border-radius: 6px;
    }
  </style>
</head>
<body>

  <h1>🎬 CineScope Movie Library</h1>
  <p style="text-align:center;">Explore, filter, and download your favorite movies.</p>

  <!-- Filters section -->
  <div class="filters">
    <?php if (!$isLoggedIn): ?>
      <input type="text" id="searchTitle" placeholder="Search by title...">
      <select id="filterGenre">
        <option value="">All Genres</option>
        <option value="Action">Action</option>
        <option value="Comedy">Comedy</option>
        <option value="Drama">Drama</option>
        <option value="Horror">Horror</option>
        <option value="Sci-Fi">Sci-Fi</option>
      </select>
      <select id="filterYear">
        <option value="">All Years</option>
        <?php
        $years = $conn->query("SELECT DISTINCT year FROM movies ORDER BY year DESC");
        while ($yr = $years->fetch_assoc()):
        ?>
          <option value="<?= htmlspecialchars($yr['year']) ?>"><?= htmlspecialchars($yr['year']) ?></option>
        <?php endwhile; ?>
      </select>
    <?php else: ?>
      <p style="text-align:center;">Filters are hidden after login.</p>
    <?php endif; ?>
  </div>

  <div class="movie-grid" id="movieGrid">
    <?php
    $result = $conn->query("SELECT * FROM movies ORDER BY created_at DESC");
    while ($movie = $result->fetch_assoc()):
        $movieId = $movie['id'];
        $avgRating = "N/A";
        $totalReviews = 0;
        $commentCount = 0;

        $ratingQ = $conn->query("SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews FROM ratings WHERE movie_id = $movieId");
        if ($ratingQ && $ratingQ->num_rows > 0) {
            $ratingData = $ratingQ->fetch_assoc();
            $avgRating = round($ratingData['avg_rating'], 1) ?: "N/A";
            $totalReviews = $ratingData['total_reviews'];
        }

        $commentQ = $conn->query("SELECT COUNT(*) as total_comments FROM comments WHERE movie_id = $movieId");
        if ($commentQ && $row = $commentQ->fetch_assoc()) {
            $commentCount = $row['total_comments'];
        }
    ?>
      <div class="movie">
        <img src="../assets/posters/<?= htmlspecialchars($movie['poster']) ?>" alt="<?= htmlspecialchars($movie['title']) ?>">
        <h3><?= htmlspecialchars($movie['title']) ?></h3>
        <p><strong>Genre:</strong> <?= htmlspecialchars($movie['genre']) ?></p>
        <p><strong>Year:</strong> <?= htmlspecialchars($movie['year']) ?></p>
        <p><strong>Description:</strong> <?= nl2br(htmlspecialchars($movie['description'])) ?></p>
        <div class="meta">⭐ <?= $avgRating ?> (<?= $totalReviews ?> reviews)<br>💬 <?= $commentCount ?> comments</div>
        <a class="download-btn" href="download-movie.php?id=<?= $movie['id'] ?>" target="_blank">📥 Download Info</a>
      </div>
    <?php endwhile; ?>
  </div>

  <script>
    function loadFilteredMovies() {
      const title = document.getElementById("searchTitle").value;
      const genre = document.getElementById("filterGenre").value;
      const year = document.getElementById("filterYear").value;

      fetch(`../server/filter-movies.php?title=${encodeURIComponent(title)}&genre=${genre}&year=${year}`)
        .then(res => res.text())
        .then(data => {
          document.getElementById("movieGrid").innerHTML = data;
        });
    }

    // Attach event listeners only if filters are visible
    <?php if (!$isLoggedIn): ?>
      document.getElementById("searchTitle").addEventListener("input", loadFilteredMovies);
      document.getElementById("filterGenre").addEventListener("change", loadFilteredMovies);
      document.getElementById("filterYear").addEventListener("change", loadFilteredMovies);
    <?php endif; ?>
  </script>

</body>
</html>