<?php
session_start();
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Logging Out</title>
  <meta http-equiv="refresh" content="2;url=login.php">
  <style>
    :root {
      --bg: #0f0f13;
      --card-bg: #1a1a25;
      --accent: #4ade80;
      --text: #f3f3f3;
      --muted: #9ca3af;
    }

    body {
      background-color: var(--bg);
      color: var(--text);
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
    }

    .logout-box {
      background-color: var(--card-bg);
      padding: 40px;
      border-radius: 12px;
      text-align: center;
      box-shadow: 0 0 20px rgba(0,0,0,0.5);
      max-width: 400px;
      width: 100%;
    }

    .spinner {
      border: 4px solid #333;
      border-top: 4px solid var(--accent);
      border-radius: 50%;
      width: 40px;
      height: 40px;
      margin: 0 auto 20px;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
  </style>
</head>
<body>
  <div class="logout-box">
    <div class="spinner"></div>
    <h2>You've been logged out</h2>
    <p>Redirecting to login...</p>
  </div>
</body>
</html>