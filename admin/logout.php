<?php
session_start();
session_unset();
session_destroy();
header("Location: login.php");
exit;
?>
<?php
session_start();
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Logged Out</title>
  <meta http-equiv="refresh" content="2;url=login.php">
  <style>
    body {
      background-color: #121212;
      color: #ffffff;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
    }

    .message-box {
      text-align: center;
      background: #1e1e1e;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 0 20px rgba(0, 255, 100, 0.1), 0 0 30px rgba(0, 255, 100, 0.05);
    }

    .message-box h2 {
      font-size: 24px;
      color: #4caf50;
    }

    .message-box p {
      font-size: 16px;
      margin-top: 10px;
      color: #cccccc;
    }
  </style>
</head>
<body>
  <div class="message-box">
    <h2>✅ Logged Out Successfully</h2>
    <p>Redirecting to login page...</p>
  </div>
</body>
</html>
