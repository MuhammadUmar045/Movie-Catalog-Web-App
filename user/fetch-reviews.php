<?php
require_once '../includes/db.php';

$movie_id = isset($_GET['movie_id']) ? intval($_GET['movie_id']) : 0;
$output = "";

if ($movie_id > 0) {
    $stmt = $conn->prepare("
        SELECT c.comment, c.rating, c.created_at, u.username 
        FROM comments c 
        JOIN users u ON c.user_id = u.id 
        WHERE c.movie_id = ? 
        ORDER BY c.created_at DESC
    ");
    $stmt->bind_param("i", $movie_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $stars = str_repeat("⭐", (int)$row['rating']);
            $output .= "<div style='margin-top:10px;text-align:left;'>
                <strong>" . htmlspecialchars($row['username']) . "</strong> – $stars<br>
                <p>" . nl2br(htmlspecialchars($row['comment'])) . "</p>
                <hr style='border: 0.5px solid #444;'>
            </div>";
        }
    } else {
        $output = "💬 No reviews yet.";
    }
    $stmt->close();
} else {
    $output = "❌ Invalid movie ID.";
}

echo $output;
