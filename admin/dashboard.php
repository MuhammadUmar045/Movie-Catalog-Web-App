<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include '../includes/db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard – CineScope</title>
  <style>
    body {
      background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
      color: #ffffff;
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 30px;
    }

    h1 {
      text-align: center;
      font-size: 32px;
      margin-bottom: 10px;
      color: #66ffcc;
    }

    a.logout {
      position: absolute;
      top: 20px;
      right: 30px;
      background-color: #ff4c4c;
      padding: 8px 16px;
      border-radius: 6px;
      color: white;
      text-decoration: none;
      font-weight: bold;
      transition: background 0.3s;
    }

    a.logout:hover {
      background-color: #e03b3b;
    }

    a.add {
      display: block;
      margin: 30px auto;
      background: #00c896;
      color: white;
      font-weight: bold;
      text-decoration: none;
      padding: 12px 30px;
      border-radius: 10px;
      width: max-content;
      font-size: 16px;
      transition: 0.3s ease;
      text-align: center;
      box-shadow: 0 0 10px rgba(0,255,200,0.3);
    }

    a.add:hover {
      background: #00a17c;
      box-shadow: 0 0 15px rgba(0,255,200,0.6);
    }

    h2 {
      text-align: center;
      font-size: 24px;
      margin-top: 40px;
      color: #e0f7fa;
    }

    table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0 15px;
      margin-top: 20px;
    }

    th {
      background-color: #263238;
      color: #00e5ff;
      padding: 14px;
      font-size: 15px;
      border-radius: 10px 10px 0 0;
    }

    td {
      background-color: #1e1e2f;
      padding: 16px;
      text-align: center;
      border-bottom: 1px solid #333;
      font-size: 14px;
      border-radius: 0 0 10px 10px;
      transition: transform 0.2s;
    }

    tr:hover td {
      transform: scale(1.01);
      background-color: #2b2b44;
    }

    img {
      border-radius: 8px;
      box-shadow: 0 0 6px rgba(0,0,0,0.6);
    }

    a.edit, a.delete {
      text-decoration: none;
      padding: 8px 14px;
      border-radius: 6px;
      font-weight: bold;
      font-size: 14px;
      margin: 0 4px;
      display: inline-block;
      transition: 0.3s;
    }

    a.edit {
      background-color: #2196f3;
      color: white;
    }

    a.edit:hover {
      background-color: #1976d2;
    }

    a.delete {
      background-color: #f44336;
      color: white;
    }

    a.delete:hover {
      background-color: #d32f2f;
    }

    @media screen and (max-width: 768px) {
      td, th {
        font-size: 13px;
        padding: 10px;
      }
      a.edit, a.delete {
        padding: 6px 10px;
        font-size: 13px;
      }
    }
  </style>
</head>
<body>

<h1>✅ Welcome, Admin <?= htmlspecialchars($_SESSION['admin']) ?>!</h1>
<a href="logout.php" class="logout">🚪 Logout</a>

<a href="add-movie.php" class="add">➕ Add New Movie</a>

<h2>🎥 All Uploaded Movies</h2>

<table>
  <tr>
    <th>Poster</th>
    <th>Title</th>
    <th>Genre</th>
    <th>Year</th>
    <th>Actions</th>
  </tr>

  <?php
  $result = $conn->query("SELECT * FROM movies ORDER BY created_at DESC");
  while ($movie = $result->fetch_assoc()):
  ?>
    <tr>
      <td><img src="../assets/posters/<?= $movie['poster'] ?>" width="70" height="100" style="object-fit: cover;"></td>
      <td><?= htmlspecialchars($movie['title']) ?></td>
      <td><?= htmlspecialchars($movie['genre']) ?></td>
      <td><?= htmlspecialchars($movie['year']) ?></td>
      <td>
        <a href="edit-movie.php?id=<?= $movie['id'] ?>" class="edit">✏️ Edit</a>
        <a href="delete-movie.php?id=<?= $movie['id'] ?>" class="delete" onclick="return confirm('Are you sure you want to delete this movie?')">🗑️ Delete</a>
      </td>
    </tr>
  <?php endwhile; ?>
</table>

</body>
</html>
