<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    exit("❌ Unauthorized access");
}

$movie_id = $_POST['movie_id'];
$rating = $_POST['rating'];
$comment = trim($_POST['comment']);
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Insert review
$stmt = $conn->prepare("INSERT INTO movie_reviews (movie_id, user_id, username, rating, comment) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("iisis", $movie_id, $user_id, $username, $rating, $comment);
$stmt->execute();

// Display latest reviews for the movie
$reviews = $conn->query("SELECT username, rating, comment, created_at FROM movie_reviews WHERE movie_id = $movie_id ORDER BY created_at DESC");

$output = "<h4>📋 Recent Reviews:</h4>";
while ($row = $reviews->fetch_assoc()) {
    $output .= "<p><strong>" . htmlspecialchars($row['username']) . "</strong> ({$row['rating']}⭐): " . htmlspecialchars($row['comment']) . "<br><small>{$row['created_at']}</small></p>";
}

echo $output;
?>
