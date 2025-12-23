<?php
session_start();

// Redirect if already logged in
if (isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit();
}

$msg = "";

// Hardcoded admin credentials
$adminUsername = "umair";
$adminPassword = "umair123";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === $adminUsername && $password === $adminPassword) {
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $msg = "❌ Invalid admin credentials.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Admin Login – CineScope</title>
    <style>
       :root {
  --bg-gradient: linear-gradient(to right bottom, #0f0f13, #1a1a25);
  --card-bg: rgba(26, 26, 40, 0.9);
  --accent: #4ade80;
  --accent-hover: #34d399;
  --input-bg: #272736;
  --text: #f3f3f3;
  --radius: 12px;
  --transition: all 0.3s ease-in-out;
}

body {
  margin: 0;
  padding: 0;
  font-family: 'Segoe UI', sans-serif;
  background: var(--bg-gradient);
  height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--text);
}

.login-box {
  background-color: var(--card-bg);
  backdrop-filter: blur(12px);
  border-radius: var(--radius);
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.6);
  padding: 40px 30px;
  width: 360px;
  animation: fadeIn 0.6s ease-out;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

.logo {
  font-size: 32px;
  color: var(--accent);
  text-align: center;
  margin-bottom: 10px;
  font-weight: bold;
}

h2 {
  text-align: center;
  font-size: 22px;
  color: #fff;
  margin-bottom: 30px;
}

input[type="text"],
input[type="password"] {
  width: 100%;
  padding: 12px;
  margin: 10px 0 16px;
  background-color: var(--input-bg);
  border: none;
  border-radius: var(--radius);
  font-size: 15px;
  color: var(--text);
  transition: var(--transition);
}

input:focus {
  outline: none;
  background-color: #333;
  box-shadow: 0 0 0 2px var(--accent);
}

button {
  width: 100%;
  padding: 12px;
  background-color: var(--accent);
  border: none;
  border-radius: var(--radius);
  font-size: 16px;
  font-weight: bold;
  color: white;
  cursor: pointer;
  transition: var(--transition);
}

button:hover {
  background-color: var(--accent-hover);
  transform: translateY(-2px);
  box-shadow: 0 6px 15px rgba(74, 222, 128, 0.4);
}

.error-message {
  margin-top: 15px;
  color: #f87171;
  font-size: 14px;
  text-align: center;
}

@media screen and (max-width: 400px) {
  .login-box {
    width: 90%;
    padding: 30px 20px;
  }

  h2 {
    font-size: 20px;
  }
}
    </style>
</head>
<body>

<div class="login-box">
    <div class="logo">🎬 CineScope</div>
    <h2>Admin Login</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">🔐 Login</button>
        <?php if ($msg): ?>
            <div class="error-message"><?= $msg ?></div>
        <?php endif; ?>
    </form>
</div>

</body>
</html>
