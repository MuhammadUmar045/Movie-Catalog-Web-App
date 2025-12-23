<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include '../includes/db.php';

// Handle search query
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

// Build SQL query based on search
if (!empty($search)) {
    $sql = "SELECT * FROM movies WHERE title LIKE '%$search%' OR genre LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM movies ORDER BY created_at DESC";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>CineScope – Movies</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">       
  <style>


/* Search Bar Styles */
.search-bar {
  text-align: center;
  margin-bottom: 30px;
  width: 100%;
  max-width: 600px;
}

.search-bar form {
  display: flex;
  justify-content: center;
  gap: 10px;
  align-items: center;
}

.search-bar input[type="text"] {
  flex: 1;
  padding: 12px 16px;
  border-radius: var(--radius);
  border: none;
  background-color: #272736;
  color: var(--text);
  font-size: 14px;
  transition: var(--transition);
}

.search-bar input[type="text"]:focus {
  outline: none;
  background-color: #333;
  box-shadow: 0 0 0 2px var(--accent);
}

.search-bar button {
  padding: 12px 20px;
  background-color: var(--accent);
  color: white;
  border: none;
  border-radius: var(--radius);
  cursor: pointer;
  font-weight: bold;
  transition: var(--transition);
}

.search-bar button:hover {
  background-color: var(--accent-hover);
}


      :root {
  --bg: #0f0f13;
  --card-bg: #1a1a25;
  --accent: #4ade80;
  --accent-hover: #34d399;
  --text: #f3f3f3;
  --muted: #9ca3af;
  --like: #e91e63;
  --success: #4caf50;
  --radius: 12px;
  --transition: all 0.3s ease-in-out;
}

* {
  box-sizing: border-box;
}

body {
  margin: 0;
  padding: 0;
  font-family: 'Segoe UI', sans-serif;
  background-color: var(--bg);
  color: var(--text);
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 30px 20px;
}

h1,
h2 {
  text-align: center;
  margin-bottom: 20px;
  color: var(--accent);
  font-weight: 600;
}

.logout {
  position: absolute;
  top: 20px;
  right: 20px;
  color: #ef4444;
  font-weight: bold;
  text-decoration: none;
  transition: var(--transition);
}

.logout:hover {
  color: #dc2626;
}

.filters {
  display: flex;
  justify-content: center;
  flex-wrap: wrap;
  gap: 10px;
  margin-bottom: 30px;
  max-width: 800px;
}

.filters input,
.filters select {
  padding: 12px;
  border-radius: var(--radius);
  border: none;
  background-color: #272736;
  color: var(--text);
  min-width: 160px;
  transition: var(--transition);
}

.filters input:focus,
.filters select:focus {
  outline: none;
  background-color: #333;
  box-shadow: 0 0 0 2px var(--accent);
}

.movie-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); /* Adjust minmax values as needed */
  gap: 25px;
  width: 100%;
  max-width: 1200px;
  margin: auto;
}

.movie {
  background-color: var(--card-bg);
  border-radius: var(--radius);
  padding: 16px;
  display: flex;
  flex-direction: column;
  align-items: center;
  transition: var(--transition);
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
  width: 280px; /* Fixed width for consistency */
}
.movie:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.6);
}

.movie img {
  width: 100%;
  height: 300px;
  object-fit: cover;
  border-radius: var(--radius);
  transition: transform 0.3s ease;
}

.movie img:hover {
  transform: scale(1.03);
}

.movie h3 {
  margin: 15px 0 5px;
  font-size: 1.1rem;
  color: var(--text);
}

.movie p {
  margin: 4px 0;
  color: var(--muted);
  font-size: 14px;
  text-align: center;
}

.movie a {
  color: var(--success);
  text-decoration: none;
  margin-top: 5px;
  font-size: 14px;
}

.like-btn {
  margin-top: 10px;
  padding: 8px 14px;
  background-color: #374151;
  border: none;
  color: white;
  border-radius: var(--radius);
  cursor: pointer;
  font-weight: bold;
  transition: var(--transition);
}

.like-btn:hover {
  background-color: var(--accent-hover);
}

.like-btn.liked {
  background-color: var(--like);
}

.like-btn.liked:hover {
  background-color: #ff4081;
}

.review-form {
  margin-top: 15px;
  width: 100%;
  background-color: #191922;
  padding: 12px;
  border-radius: var(--radius);
  border: 1px solid #2c2c3a;
}

.review-form label {
  display: block;
  margin-bottom: 6px;
  font-size: 13px;
  color: var(--muted);
}

.review-form select,
.review-form textarea {
  width: 100%;
  padding: 10px;
  margin-top: 4px;
  border-radius: var(--radius);
  border: none;
  background-color: #262632;
  color: var(--text);
  font-size: 14px;
  resize: vertical;
  transition: var(--transition);
}

.review-form select:focus,
.review-form textarea:focus {
  outline: none;
  background-color: #333;
  box-shadow: 0 0 0 2px var(--accent);
}

.review-form button {
  margin-top: 10px;
  padding: 8px 14px;
  background-color: var(--accent);
  color: white;
  border: none;
  border-radius: var(--radius);
  cursor: pointer;
  transition: var(--transition);
}

.review-form button:hover {
  background-color: var(--accent-hover);
}

.reviews {
  background-color: #13131a;
  padding: 10px;
  </style>
</head>
<body>

<h1>🎬 Welcome, <?= htmlspecialchars($_SESSION['username']) ?></h1>
<a href="logout.php" class="logout">Logout</a>

<!-- 🔍 Search Bar -->
<div class="search-bar">
  <form method="GET" action="movie-list.php">
    <input type="text" name="search" placeholder="Search by movie title or genre..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit">Search</button>
  </form>
</div>

<h2>Now Showing</h2>

<!-- Filters section -->
<?php if (!isset($_SESSION['user_id'])): ?>
<div class="filters">
  <input type="text" id="searchTitle" placeholder="Search by title...">
  <select id="filterGenre">
    <option value="">All Genres</option>
    <option value="Action">Action</option>
    <option value="Comedy">Comedy</option>
    <option value="Drama">Drama</option>
    <option value="Horror">Horror</option>
  </select>
  <select id="filterYear">
    <option value="">All Years</option>
    <?php
    $years = $conn->query("SELECT DISTINCT year FROM movies ORDER BY year DESC");
    while ($y = $years->fetch_assoc()):
    ?>
      <option value="<?= $y['year'] ?>"><?= $y['year'] ?></option>
    <?php endwhile; ?>
  </select>
</div>
<?php endif; ?>

<div class="movie-grid" id="movieGrid">
  <?php
  while ($movie = $result->fetch_assoc()):
    $movieId = $movie['id'];
  ?>
    <div class="movie" data-movie-id="<?= $movieId ?>">
      <img src="../assets/posters/<?= htmlspecialchars($movie['poster']) ?>" alt="<?= htmlspecialchars($movie['title']) ?>">
      <h3><?= htmlspecialchars($movie['title']) ?></h3>
      <p><?= htmlspecialchars($movie['genre']) ?> (<?= htmlspecialchars($movie['year']) ?>)</p>
      <p><?= htmlspecialchars($movie['description']) ?></p>
      <a href="movie-pdf.php?id=<?= $movieId ?>" target="_blank">📥 Download Movie</a>

      <?php
        $likesRes = $conn->query("SELECT COUNT(*) AS total FROM likes WHERE movie_id = $movieId");
        $likesCount = $likesRes->fetch_assoc()['total'] ?? 0;

        $userLiked = false;
        if (isset($_SESSION['user_id'])) {
          $uid = $_SESSION['user_id'];
          $checkLiked = $conn->query("SELECT id FROM likes WHERE user_id = $uid AND movie_id = $movieId");
          $userLiked = $checkLiked->num_rows > 0;
        }
      ?>

      <button class="like-btn <?= $userLiked ? 'liked' : '' ?>" data-id="<?= $movieId ?>">
        ❤️ Like (<span class="like-count"><?= $likesCount ?></span>)
      </button>

      <form class="review-form" method="POST" action="rate-comment.php">
        <input type="hidden" name="movie_id" value="<?= $movieId ?>">
        <label>⭐ Rate this movie:</label>
        <select name="rating" required>
          <option value="">Select</option>
          <?php for ($i = 1; $i <= 5; $i++): ?>
            <option value="<?= $i ?>"><?= $i ?> Star<?= $i > 1 ? 's' : '' ?></option>
          <?php endfor; ?>
        </select>
        <label>💬 Your Comment:</label>
        <textarea name="comment" rows="3" placeholder="Your thoughts..." required></textarea>
        <button type="submit">📤 Submit</button>
      </form>

      <div class="reviews" id="reviews-<?= $movieId ?>">🔄 Loading reviews...</div>
    </div>
  <?php endwhile; ?>
</div>

<script>
// Load reviews via AJAX
document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll('.movie').forEach(movieDiv => {
    const movieId = movieDiv.getAttribute('data-movie-id');
    const reviewsContainer = movieDiv.querySelector('.reviews');

    fetch(`fetch-reviews.php?movie_id=${movieId}`)
      .then(res => res.text())
      .then(data => {
        reviewsContainer.innerHTML = data;
      })
      .catch(() => {
        reviewsContainer.innerHTML = "⚠️ Error loading reviews";
      });
  });
});

// Like button AJAX
document.querySelectorAll('.like-btn').forEach(btn => {
  btn.addEventListener('click', async () => {
    const movieId = btn.getAttribute('data-id');
    const res = await fetch('../server/like-movie.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'movie_id=' + movieId
    });

    const data = await res.json();
    const span = btn.querySelector('.like-count');

    if (data.status === 'liked') {
      btn.classList.add('liked');
      span.textContent = parseInt(span.textContent) + 1;
    } else if (data.status === 'unliked') {
      btn.classList.remove('liked');
      span.textContent = parseInt(span.textContent) - 1;
    }
  });
});
</script>

</body>
</html>