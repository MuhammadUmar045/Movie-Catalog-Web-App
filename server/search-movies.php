<?php
require_once '../includes/db.php';

$title = $_GET['title'] ?? '';
$genre = $_GET['genre'] ?? '';
$year = $_GET['year'] ?? '';

$sql = "SELECT * FROM movies WHERE 1=1";

if ($title !== '') {
  $safeTitle = $conn->real_escape_string($title);
  $sql .= " AND title LIKE '%$safeTitle%'";
}

if ($genre !== '') {
  $safeGenre = $conn->real_escape_string($genre);
  $sql .= " AND genre = '$safeGenre'";
}

if ($year !== '') {
  $safeYear = $conn->real_escape_string($year);
  $sql .= " AND year = '$safeYear'";
}

$sql .= " ORDER BY created_at DESC";

$result = $conn->query($sql);

$movies = [];
while ($row = $result->fetch_assoc()) {
  $movies[] = $row;
}

header('Content-Type: application/json');
echo json_encode($movies);
