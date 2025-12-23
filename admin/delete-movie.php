<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require_once '../includes/db.php';

$id = $_GET['id'] ?? 0;

// If confirmation submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    $res = $conn->query("SELECT poster FROM movies WHERE id=$id");
    if ($row = $res->fetch_assoc()) {
        $posterPath = "../assets/posters/" . $row['poster'];
        if (file_exists($posterPath)) {
            unlink($posterPath);
        }
    }

    $conn->query("DELETE FROM movies WHERE id = $id");
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Delete Movie – CineScope</title>
  <style>
    body {
      background-color: #121212;
      color: white;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
    }

    .container {
      background-color: #1e1e1e;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 0 12px rgba(0, 0, 0, 0.6);
      text-align: center;
      max-width: 500px;
    }

    h2 {
      color: #f44336;
      margin-bottom: 20px;
    }

    p {
      margin-bottom: 30px;
      font-size: 16px;
    }

    form {
      display: flex;
      justify-content: center;
      gap: 15px;
    }

    button, a {
      padding: 10px 20px;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      text-decoration: none;
      color: white;
    }

    button.confirm {
      background-color: #f44336;
    }

    a.cancel {
      background-color: #4caf50;
    }

    button:hover {
      background-color: #d32f2f;
    }

    a.cancel:hover {
      background-color: #388e3c;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>⚠ Confirm Deletion</h2>
  <p>Are you sure you want to permanently delete this movie?</p>

  <form method="POST">
    <button type="submit" name="confirm_delete" class="confirm">Yes, Delete</button>
    <a href="dashboard.php" class="cancel">Cancel</a>
  </form>
</div>

</body>
</html>
