<?php
require_once 'includes/db.php';
?>

<!DOCTYPE html>
<html>
<head>
  <title>CineScope</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
  :root {
  --accent-color: #4caf50;
  --bg-dark: #121212;
  --card-bg: #1e1e1e;
  --text-light: #fff;
  --text-muted: #ccc;
  --transition: 0.3s ease-in-out;
  --shadow: rgba(0, 0, 0, 0.4);
}

* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

body {
  background-color: var(--bg-dark);
  color: var(--text-light);
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  line-height: 1.6;
  padding: 20px 10px;
  text-align: center;
}

h1 {
  font-size: 2rem;
  margin-bottom: 8px;
  color: var(--accent-color);
}

p {
  color: var(--text-muted);
  margin-top: 0;
  font-size: 1rem;
}

.auth-buttons {
  margin: 20px auto;
  display: flex;
  justify-content: center;
  flex-wrap: wrap;
  gap: 10px;
}

.auth-buttons a {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 12px 20px;
  color: white;
  background: var(--accent-color);
  border-radius: 30px;
  text-decoration: none;
  font-weight: bold;
  transition: var(--transition);
  min-width: 120px;
  gap: 8px;
}

.auth-buttons a:hover {
  background-color: #388e3c;
  transform: translateY(-2px);
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
}

.filters {
  margin: 20px auto;
  display: flex;
  justify-content: center;
  gap: 10px;
  flex-wrap: wrap;
  max-width: 800px;
}

.filters input,
.filters select {
  padding: 10px 12px;
  border-radius: 6px;
  border: none;
  width: 180px;
  font-size: 14px;
  background-color: #2a2a2a;
  color: var(--text-light);
  transition: var(--transition);
}

.filters input:focus,
.filters select:focus {
  outline: none;
  background-color: #333;
}

.movie-grid {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  margin-top: 30px;
  gap: 25px;
  padding: 0 10px;
}

.movie {
  background: var(--card-bg);
  border-radius: 10px;
  width: 240px;
  padding: 15px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.movie:hover {
  transform: scale(1.03);
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.6);
}

.movie img {
  width: 100%;
  height: 320px;
  object-fit: cover;
  border-radius: 8px;
  transition: transform 0.3s ease;
}

.movie img:hover {
  transform: scale(1.05);
}

.movie h3 {
  margin: 10px 0 5px;
  font-size: 1.1rem;
  color: #fff;
}

.movie p {
  font-size: 14px;
  color: var(--text-muted);
  margin-bottom: 5px;
  overflow: hidden;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
}

.movie small {
  color: #aaa;
  font-size: 13px;
}

.meta {
  margin-top: 8px;
  font-size: 13px;
  color: #bbb;
  display: flex;
  justify-content: space-between;
  align-items: center;
}
  </style>
</head>
<body>

  <h1>🎥 Welcome to  CineScope</h1>
  <p>Explore the latest movies. Login to download, rate and comment!</p>

  <div class="auth-buttons">
    <a href="user/login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
    <a href="user/register.php"><i class="fas fa-user-plus"></i> Register</a>
    <a href="help.php"><i class="fas fa-question-circle"></i> Help</a>
    <a href="blogs.php"><i class="fas fa-blog"></i> Blogs</a>
    <a href="about.php"><i class="fas fa-info-circle"></i> About</a>
  </div>

  <div class="filters">
    <input type="text" id="searchTitle" placeholder="Search by title...">
    <select id="filterGenre">
      <option value="">All Genres</option>
      <option value="Action">Action</option>
      <option value="Comedy">Comedy</option>
      <option value="Drama">Drama</option>
      <option value="Horror">Horror</option>
      <option value="Sci-Fi">Sci-Fi</option>
      <option value="Anime">Anime</option>
      <option value="Family">Family</option>
      <option value="War">War</option>
    </select>
    <select id="filterYear">
      <option value="">All Years</option>
      <?php
      $years = $conn->query("SELECT DISTINCT year FROM movies ORDER BY year DESC");
      while ($yr = $years->fetch_assoc()):
      ?>
      <option value="<?= $yr['year'] ?>"><?= $yr['year'] ?></option>
      <?php endwhile; ?>
    </select>
  </div>

  <div class="movie-grid" id="movieGrid">
    <?php
    $movies = $conn->query("SELECT * FROM movies ORDER BY created_at DESC");
    while ($movie = $movies->fetch_assoc()):
        $movieId = $movie['id'];
        $avgRating = "N/A";
        $totalReviews = 0;
        $commentCount = 0;

        try {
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
        } catch (Exception $e) {}
    ?>
    <div class="movie">
      <img src="assets/posters/<?= htmlspecialchars($movie['poster']) ?>" alt="<?= htmlspecialchars($movie['title']) ?>">
      <h3><?= htmlspecialchars($movie['title']) ?></h3>
      <p><?= htmlspecialchars($movie['description']) ?></p>
      <small><?= htmlspecialchars($movie['genre']) ?> | <?= htmlspecialchars($movie['year']) ?></small>
      <div class="meta">⭐ <?= $avgRating ?> (<?= $totalReviews ?> reviews)<br>💬 <?= $commentCount ?> comments</div>
    </div>
    <?php endwhile; ?>
  </div>

  <script>
    function loadFilteredMovies() {
      const title = document.getElementById("searchTitle").value;
      const genre = document.getElementById("filterGenre").value;
      const year = document.getElementById("filterYear").value;

      const isUserPage = window.location.pathname.includes('/user/');
      const basePath = isUserPage ? '../server/' : 'server/';

      fetch(`${basePath}filter-movies.php?title=${encodeURIComponent(title)}&genre=${genre}&year=${year}`)
        .then(res => res.text())
        .then(data => {
          document.getElementById("movieGrid").innerHTML = data;
        });
    }

    document.getElementById("searchTitle").addEventListener("input", loadFilteredMovies);
    document.getElementById("filterGenre").addEventListener("change", loadFilteredMovies);
    document.getElementById("filterYear").addEventListener("change", loadFilteredMovies);
  </script>

</body>
</html>
