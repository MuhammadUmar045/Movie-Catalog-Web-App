<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>About – CineScope</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <style>
    :root {
      --bg-gradient: linear-gradient(135deg, #0f2027, #203a43, #2c5364); 
      --card-bg: rgba(255, 255, 255, 0.05);
      --text-color: #fff;
      --accent-color: #00ffc3;
      --btn-bg: linear-gradient(135deg, #00c896, #00a17c);
      --btn-hover: linear-gradient(135deg, #00ffcc, #00c896);
      --border-radius: 16px;
      --transition: all 0.3s ease-in-out;
    }

    body {
      margin: 0;
      padding: 0;
      font-family: 'Poppins', sans-serif;
      background: var(--bg-gradient);
      color: var(--text-color);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
    }

    .about-card {
      background: var(--card-bg);
      backdrop-filter: blur(12px);
      border-radius: var(--border-radius);
      padding: 40px 30px;
      max-width: 700px;
      width: 90%;
      box-shadow: 0 0 25px rgba(0, 255, 200, 0.1);
      animation: fadeInUp 1s ease-out;
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    h1 {
      font-size: 2.5rem;
      color: var(--accent-color);
      margin-bottom: 20px;
      letter-spacing: 1px;
    }

    p {
      font-size: 1.1rem;
      line-height: 1.7;
      color: #ddd;
      margin-bottom: 20px;
    }

    strong {
      color: white;
    }

    a {
      color: var(--accent-color);
      text-decoration: none;
      transition: var(--transition);
    }

    a:hover {
      color: #00ffea;
      text-shadow: 0 0 6px rgba(0, 255, 255, 0.5);
    }

    .back-btn {
      display: inline-block;
      margin-top: 20px;
      padding: 12px 24px;
      background: var(--btn-bg);
      color: white;
      font-weight: bold;
      border-radius: var(--border-radius);
      text-decoration: none;
      transition: var(--transition);
    }

    .back-btn:hover {
      background: var(--btn-hover);
      box-shadow: 0 0 15px rgba(0, 255, 200, 0.4);
      transform: scale(1.03);
    }

    @media (max-width: 600px) {
      .about-card {
        padding: 30px 20px;
      }

      h1 {
        font-size: 2rem;
      }

      p {
        font-size: 1rem;
      }
    }
  </style>
</head>
<body>

  <div class="about-card">
    <h1>🎥 About CineScope</h1>
    <p>
      <strong>CineScope</strong> is a powerful movie platform built using PHP, AJAX, and MySQL.<br>
      It allows users to explore, rate, comment on, and download detailed information about their favorite films.<br><br>
      Designed for performance and interactivity, CineScope delivers an immersive experience for cinema lovers.<br><br>
      👨‍💻 Created by <strong>Umair Farooq</strong> as part of a final-year academic project.<br><br>
      📧 Contact: <a href="mailto:umair@example.com">umair@example.com</a>
    </p>
    <a href="index.php" class="back-btn">⬅ Back to Home</a>
  </div>

</body>
</html>