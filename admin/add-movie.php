<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require_once '../includes/db.php';

$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $genre = $_POST['genre'];
    $year = $_POST['year'];
    $trailer = $_POST['trailer'];
    $download = $_POST['download'];
    $description = $_POST['description'];

    $poster = '';
    if ($_FILES['poster']['name']) {
        $targetDir = "../assets/posters/";
        $poster = time() . "_" . basename($_FILES["poster"]["name"]);
        $targetFile = $targetDir . $poster;
        move_uploaded_file($_FILES["poster"]["tmp_name"], $targetFile);
    }

    $stmt = $conn->prepare("INSERT INTO movies (title, genre, year, poster, trailer_link, download_link, description) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssissss", $title, $genre, $year, $poster, $trailer, $download, $description);
    $msg = $stmt->execute() ? "✅ Movie added!" : "❌ Error adding movie.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Movie – CineScope</title>
    <style>
        body {
            background: linear-gradient(to right, #0f0f0f, #1c1c1c);
            font-family: 'Segoe UI', sans-serif;
            color: white;
            margin: 0;
            padding: 30px 15px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .back-btn {
            display: inline-block;
            margin-bottom: 25px;
            padding: 10px 20px;
            background-color: #3b82f6;
            color: white;
            text-decoration: none;
            font-weight: bold;
            border-radius: 8px;
            transition: background 0.3s;
        }

        .back-btn:hover {
            background-color: #2563eb;
        }

        h2 {
            margin-bottom: 20px;
            color: #66ffcc;
            text-shadow: 0 0 3px #000;
        }

        form {
            background: #1e1e2e;
            padding: 30px 25px;
            border-radius: 12px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            background-color: #2d2d3a;
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 15px;
        }

        input::placeholder, textarea::placeholder {
            color: #aaa;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #00c896;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            color: white;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background-color: #00a17c;
        }

        .msg {
            margin-top: 20px;
            font-size: 15px;
            text-align: center;
        }
    </style>
</head>
<body>

<a href="dashboard.php" class="back-btn">🔙 Back to Dashboard</a>

<h2>🎬 Add New Movie</h2>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="🎞️ Movie Title" required>
    <input type="text" name="genre" placeholder="🎭 Genre" required>
    <input type="number" name="year" placeholder="📅 Release Year" required>
    <input type="file" name="poster" accept="image/*" required>

    <textarea name="description" placeholder="📝 Movie Description" required></textarea>
    <textarea name="trailer" placeholder="📺 YouTube Trailer Link" required></textarea>
    <textarea name="download" placeholder="⬇️ Download Link" required></textarea>

    <button type="submit">➕ Add Movie</button>
</form>

<?php if ($msg): ?>
    <div class="msg"><?= $msg ?></div>
<?php endif; ?>

</body>
</html> 
