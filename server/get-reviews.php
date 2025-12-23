<?php
require_once '../includes/db.php';

$movieId = intval($_GET['movie_id'] ?? 0);

$reviews = [];
$result = $conn->query("SELECT r.*, u.username 
                        FROM ratings r 
                        JOIN users u ON r.user_id = u.id 
                        WHERE r.movie_id = $movieId 
                        ORDER BY r.created_at DESC");

while ($row = $result->fetch_assoc()) {
    $reviews[] = $row;
}

header('Content-Type: application/json');
echo json_encode($reviews);
?>
