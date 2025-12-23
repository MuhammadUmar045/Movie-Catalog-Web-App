<?php
session_start();
require_once '../includes/auth/admin_only.php';
require_once '../includes/db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    die("Invalid ID");
}

$stmt = $conn->prepare("SELECT * FROM movies WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$movie = $stmt->get_result()->fetch_assoc();

if (!$movie) {
    die("Movie not found.");
}

$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $genre = $_POST['genre'];
    $year = $_POST['year'];
    $trailer = $_POST['trailer'];
    $download = $_POST['download'];

    $poster = $movie['poster'];
    if (!empty($_FILES['poster']['name'])) {
        $targetDir = "../assets/posters/";
        $poster = time() . "_" . basename($_FILES["poster"]["name"]);
        move_uploaded_file($_FILES["poster"]["tmp_name"], $targetDir . $poster);
    }

    $stmt = $conn->prepare("UPDATE movies SET title=?, genre=?, year=?, poster=?, trailer_link=?, download_link=? WHERE id=?");
    $stmt->bind_param("ssisssi", $title, $genre, $year, $poster, $trailer, $download, $id);
    if ($stmt->execute()) {
        $msg = "✅ Movie updated!";
        header("Location: dashboard.php");
        exit;
    } else {
        $msg = "❌ Failed to update movie.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Movie – CineScope</title>
  <style>
    body {
      margin: 0;
      padding: 40px;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(120deg, #0f2027, #203a43, #2c5364);
      color: #fff;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      min-height: 100vh;
    }

    form {
      background: rgba(30, 30, 30, 0.9);
      padding: 30px;
      border-radius: 16px;
      max-width: 600px;
      width: 100%;
      box-shadow: 0 0 25px rgba(0,0,0,0.6);
      backdrop-filter: blur(8px);
      transition: transform 0.3s ease;
    }

    form:hover {
      transform: scale(1.01);
      box-shadow: 0 0 30px rgba(0,255,200,0.3);
    }

    h2 {
      text-align: center;
      font-size: 28px;
      margin-bottom: 20px;
      color: #66ffcc;
    }

    p {
      text-align: center;
      font-size: 14px;
      color: #f8c291;
    }

    label {
      font-weight: bold;
      margin-bottom: 6px;
      display: block;
      color: #ccc;
    }

    input, textarea {
      width: 100%;
      padding: 12px 14px;
      margin-bottom: 20px;
      border: 2px solid transparent;
      border-radius: 8px;
      font-size: 15px;
      background-color: #2c2c2c;
      color: #fff;
      outline: none;
      transition: all 0.3s ease;
    }

    input:focus, textarea:focus {
      border: 2px solid #00e6b8;
      background-color: #222;
    }

    input[type="file"] {
      background-color: transparent;
      padding: 5px 0;
    }

    img {
      display: block;
      margin: 10px auto 20px;
      max-width: 120px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.5);
    }

    button {
      width: 100%;
      padding: 14px;
      font-size: 16px;
      border: none;
      border-radius: 8px;
      background: linear-gradient(135deg, #00c896, #00a17c);
      color: white;
      font-weight: bold;
      cursor: pointer;
      box-shadow: 0 0 12px rgba(0,255,200,0.2);
      transition: all 0.3s ease;
    }

    button:hover {
      background: linear-gradient(135deg, #00ffcc, #00c896);
      box-shadow: 0 0 20px rgba(0,255,200,0.4);
      transform: scale(1.01);
    }

    @media (max-width: 600px) {
      body {
        padding: 20px;
      }
      form {
        padding: 20px;
      }
    }
  </style>
</head>
<body>

<form method="POST" enctype="multipart/form-data">
  <h2>🎬 Edit Movie</h2>
  <p><?= $msg ?></p>

  <label for="title">🎞️ Title</label>
  <input type="text" name="title" value="<?= htmlspecialchars($movie['title']) ?>" required>

  <label for="genre">📚 Genre</label>
  <input type="text" name="genre" value="<?= htmlspecialchars($movie['genre']) ?>" required>

  <label for="year">📅 Year</label>
  <input type="number" name="year" value="<?= htmlspecialchars($movie['year']) ?>" required>

  <label>📸 Current Poster:</label>
  <img src="../assets/posters/<?= $movie['poster'] ?>" alt="Current Poster">

  <label for="poster">🖼️ Change Poster</label>
  <input type="file" name="poster">

  <label for="trailer">📺 Trailer Link</label>
  <textarea name="trailer" rows="2"><?= htmlspecialchars($movie['trailer_link']) ?></textarea>

  <label for="download">⬇️ Download Link</label>
  <textarea name="download" rows="2"><?= htmlspecialchars($movie['download_link']) ?></textarea>

  <button type="submit">💾 Save Changes</button>
</form>

</body>
</html>
