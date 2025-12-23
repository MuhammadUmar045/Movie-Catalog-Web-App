<?php
session_start();
include '../includes/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if ($password === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = 'user';

            $conn->query("UPDATE users SET last_login = NOW() WHERE id = {$user['id']}");

            header("Location: movie-list.php");
            exit;
        } else {
            $message = "Invalid password.";
        }
    } else {
        $message = "User not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CineScope – User Login</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
   :root {
  --bg: #0f0f13;
  --card-bg: #1a1a25;
  --accent: #4ade80;
  --accent-hover: #34d399;
  --text: #f3f3f3;
  --muted: #9ca3af;
  --input-bg: #272736;
  --radius: 12px;
  --transition: all 0.3s ease-in-out;
}

* {
  box-sizing: border-box;
}

body {
  margin: 0;
  padding: 0;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background-color: var(--bg);
  color: var(--text);
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 100vh;
  padding: 20px;
}

.login-container {
  background-color: var(--card-bg);
  border-radius: var(--radius);
  padding: 40px;
  max-width: 400px;
  width: 100%;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.5);
  animation: fadeIn 0.6s ease-out;
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.05);
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

h2 {
  color: var(--accent);
  text-align: center;
  margin-bottom: 30px;
  font-weight: 600;
  font-size: 1.8rem;
}

form {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

label {
  display: block;
  font-size: 14px;
  color: var(--muted);
  margin-bottom: 6px;
}

input[type="text"],
input[type="password"] {
  background-color: var(--input-bg);
  border: none;
  padding: 14px;
  border-radius: var(--radius);
  color: var(--text);
  font-size: 15px;
  width: 100%;
  transition: var(--transition);
}

input:focus {
  outline: none;
  background-color: #33334a;
  box-shadow: 0 0 0 2px var(--accent);
}

button {
  background-color: var(--accent);
  color: white;
  border: none;
  padding: 14px;
  border-radius: var(--radius);
  font-weight: bold;
  font-size: 15px;
  cursor: pointer;
  transition: var(--transition);
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
}

button:hover {
  background-color: var(--accent-hover);
  transform: translateY(-2px);
  box-shadow: 0 6px 15px rgba(74, 222, 128, 0.3);
}

.message {
  color: #ef4444;
  text-align: center;
  font-size: 14px;
  margin-bottom: 15px;
}

.links {
  text-align: center;
  margin-top: 20px;
  font-size: 14px;
  color: var(--muted);
}

.links a {
  color: var(--accent);
  text-decoration: none;
  margin: 0 6px;
  transition: var(--transition);
}

.links a:hover {
  color: var(--accent-hover);
  text-decoration: underline;
}

@media (max-width: 480px) {
  .login-container {
    padding: 30px 20px;
    margin: 0 10px;
  }

  h2 {
    font-size: 1.5rem;
  }
}
  </style>
</head>
<body>

  <div class="login-container">
    <h2><i class="fas fa-user-circle"></i> CineScope Login</h2>

    <?php if ($message): ?>
      <div class="message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="post">
      <div>
        <label for="username">Username</label>
        <input type="text" name="username" id="username" required />
      </div>
      <div>
        <label for="password">Password</label>
        <input type="password" name="password" id="password" required />
      </div>
      <button type="submit"><i class="fas fa-sign-in-alt"></i> Login</button>
    </form>

    <div class="links">
      <p>Don't have an account? <a href="register.php">Register</a></p>
      <p><a href="http://localhost/cineScope/index.php">← Back to Home</a></p>
    </div>
  </div>

</body>
</html>
