<?php
session_start();
include '../includes/db.php';

$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Check if user already exists
    $check = $conn->prepare("SELECT id FROM users WHERE username=? OR email=?");
    $check->bind_param("ss", $username, $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $msg = "❌ Username or Email already taken.";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $password);
        if ($stmt->execute()) {
            $msg = "✅ Registered successfully! <a href='login.php'>Login now</a>";
        } else {
            $msg = "❌ Error: Could not register.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>User Register - CineScope</title>
  <style>
:root {
  --bg: #0f0f13;
  --card-bg: #1a1a25;
  --accent: #4ade80;
  --accent-hover: #34d399;
  --input-bg: #272736;
  --text: #f3f3f3;
  --muted: #9ca3af;
  --radius: 12px;
  --transition: all 0.3s ease-in-out;
}

body {
  margin: 0;
  padding: 0;
  font-family: 'Segoe UI', sans-serif;
  background-color: var(--bg);
  color: var(--text);
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 100vh;
  padding: 20px;
}

.form-box {
  background-color: var(--card-bg);
  border-radius: var(--radius);
  padding: 40px;
  max-width: 400px;
  width: 100%;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.5);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.05);
}

h2 {
  text-align: center;
  margin-bottom: 30px;
  font-size: 1.8rem;
  color: var(--accent);
  font-weight: 600;
}

input[type="text"],
input[type="email"],
input[type="password"] {
  width: 100%;
  padding: 14px;
  margin-bottom: 16px;
  background-color: var(--input-bg);
  border: none;
  border-radius: var(--radius);
  color: var(--text);
  font-size: 15px;
  transition: var(--transition);
}

input:focus {
  outline: none;
  background-color: #33334a;
  box-shadow: 0 0 0 2px var(--accent);
}

button {
  width: 100%;
  padding: 14px;
  background-color: var(--accent);
  color: white;
  border: none;
  border-radius: var(--radius);
  font-weight: bold;
  font-size: 15px;
  cursor: pointer;
  transition: var(--transition);
}

button:hover {
  background-color: var(--accent-hover);
  transform: translateY(-2px);
  box-shadow: 0 6px 15px rgba(74, 222, 128, 0.3);
}

.msg {
  margin-top: 15px;
  color: #fbbf24;
  text-align: center;
  font-size: 14px;
}

a {
  color: var(--accent);
  text-decoration: none;
  transition: color 0.2s;
}

a:hover {
  color: var(--accent-hover);
  text-decoration: underline;
}

@media (max-width: 480px) {
  .form-box {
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

<div class="form-box">
  <h2>Register</h2>
  <form method="POST">
    <input type="text" name="username" placeholder="Username" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Register</button>
  </form>

  <div class="msg"><?= $msg ?></div>
  <p style="text-align:center; margin-top:10px;">Already have an account? <a href="login.php">Login</a></p>
</div>

</body>
</html>
