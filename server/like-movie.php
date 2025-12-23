<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'unauthorized']);
    exit;
}

include '../includes/db.php';

$user_id = $_SESSION['user_id'];
$movie_id = isset($_POST['movie_id']) ? (int)$_POST['movie_id'] : 0;

if (!$movie_id) {
    echo json_encode(['status' => 'invalid']);
    exit;
}

// Check if user already liked this movie
$check = $conn->query("SELECT id FROM likes WHERE user_id = $user_id AND movie_id = $movie_id");

if ($check->num_rows > 0) {
    // Already liked – remove it (unlike)
    $conn->query("DELETE FROM likes WHERE user_id = $user_id AND movie_id = $movie_id");
    echo json_encode(['status' => 'unliked']);
} else {
    // Not liked – insert like
    $conn->query("INSERT INTO likes (user_id, movie_id) VALUES ($user_id, $movie_id)");
    echo json_encode(['status' => 'liked']);
}
