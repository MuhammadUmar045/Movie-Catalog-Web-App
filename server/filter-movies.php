<?php
require_once '../includes/db.php';

$title = isset($_GET['title']) ? $conn->real_escape_string($_GET['title']) : '';
$genre = isset($_GET['genre']) ? $conn->real_escape_string($_GET['genre']) : '';
$year  = isset($_GET['year'])  ? $conn->real_escape_string($_GET['year'])  : '';

// Build dynamic query
$sql = "SELECT * FROM movies WHERE 1=1";

if (!empty($title)) {
    $sql .= " AND title LIKE '%$title%'";
}
if (!empty($genre)) {
    $sql .= " AND genre = '$genre'";
}
if (!empty($year)) {
    $sql .= " AND year = '$year'";
}

$sql .= " ORDER BY created_at DESC";
$movies = $conn->query($sql);

if ($movies && $movies->num_rows > 0):
    while ($movie = $movies->fetch_assoc()):
        $movieId = $movie['id'];
        $avgRating = "N/A";
        $totalReviews = 0;
        $commentCount = 0;

        // Ratings
        $ratingQ = $conn->query("SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews FROM ratings WHERE movie_id = $movieId");
        if ($ratingQ && $ratingQ->num_rows > 0) {
            $ratingData = $ratingQ->fetch_assoc();
            $avgRating = round($ratingData['avg_rating'], 1) ?: "N/A";
            $totalReviews = $ratingData['total_reviews'];
        }

        // Comments
        $commentQ = $conn->query("SELECT COUNT(*) as total_comments FROM comments WHERE movie_id = $movieId");
        if ($commentQ && $row = $commentQ->fetch_assoc()) {
            $commentCount = $row['total_comments'];
        }
?>

<div class="movie" data-movie-id="<?= $movieId ?>">
  <img src="assets/posters/<?= htmlspecialchars($movie['poster']) ?>" alt="<?= htmlspecialchars($movie['title']) ?>">
  <h3><?= htmlspecialchars($movie['title']) ?></h3>
  <p><?= htmlspecialchars($movie['description']) ?></p>
  <small><?= htmlspecialchars($movie['genre']) ?> | <?= htmlspecialchars($movie['year']) ?></small>
  <div class="meta">
    ⭐ <?= $avgRating ?> (<?= $totalReviews ?> reviews)<br>
    💬 <?= $commentCount ?> comments
  </div>
</div>

<?php
    endwhile;
else:
  echo "<p>No movies found matching your filters.</p>";
endif;
?>
