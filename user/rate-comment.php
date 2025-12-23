<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];
$movieId = intval($_POST['movie_id']);
$rating = intval($_POST['rating']);
$comment = trim($_POST['comment']);

// Validate input
if ($rating < 1 || $rating > 5 || empty($comment)) {
    header("Location: movie-list.php?error=invalid");
    exit;
}

try {
    // Delete existing rating (optional)
    $conn->query("DELETE FROM ratings WHERE user_id = $userId AND movie_id = $movieId");

    // Insert into ratings table
    $stmt = $conn->prepare("INSERT INTO ratings (user_id, movie_id, rating, comment) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $userId, $movieId, $rating, $comment);
    $stmt->execute();
    $stmt->close();

    // ✅ Insert into comments table including the rating
    $stmt2 = $conn->prepare("INSERT INTO comments (user_id, movie_id, comment, rating) VALUES (?, ?, ?, ?)");
    $stmt2->bind_param("iisi", $userId, $movieId, $comment, $rating);
    $stmt2->execute();
    $stmt2->close();

} catch (Exception $e) {
    header("Location: movie-list.php?error=db");
    exit;
}

header("Location: movie-list.php?success=1");
exit;
