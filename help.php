<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Help - CineScope</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <style>
    :root {
      --bg-color: #0f0f0f; 
      --card-bg: rgba(255, 255, 255, 0.03);
      --text-color: #f0f0f0;
      --accent-color: #e50914;
      --border-radius: 12px;
      --transition: all 0.3s ease;
    }

    body {
      margin: 0;
      padding: 0;
      background-color: var(--bg-color);
      color: var(--text-color);
      font-family: 'Poppins', sans-serif;
      line-height: 1.7;
      padding: 40px 20px;
    }

    h1 {
      text-align: center;
      font-size: 2.5rem;
      margin-bottom: 30px;
      color: var(--accent-color);
      letter-spacing: 1px;
    }

    .faq-container {
      max-width: 700px;
      margin: 0 auto;
    }

    .faq-item {
      background: var(--card-bg);
      border-radius: var(--border-radius);
      padding: 20px 25px;
      margin-bottom: 20px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
      transition: transform 0.3s ease;
    }

    .faq-item:hover {
      transform: translateY(-4px);
    }

    .faq-question {
      font-size: 1.1rem;
      font-weight: 600;
      color: white;
      margin-bottom: 8px;
    }

    .faq-answer {
      font-size: 0.95rem;
      color: #ccc;
    }

    .back-link {
      display: block;
      text-align: center;
      margin-top: 40px;
      color: var(--accent-color);
      font-weight: 600;
      text-decoration: none;
      transition: var(--transition);
    }

    .back-link:hover {
      color: #ff2e1f;
    }
  </style>
</head>
<body>

  <h1>❓ Help / FAQs</h1>

  <div class="faq-container">
    <div class="faq-item">
      <div class="faq-question">How to register?</div>
      <div class="faq-answer">Click Register, enter details, and start rating movies.</div>
    </div>

    <div class="faq-item">
      <div class="faq-question">Can I comment on movies?</div>
      <div class="faq-answer">Yes, but only after logging in.</div>
    </div>

    <div class="faq-item">
      <div class="faq-question">Is movie download available?</div>
      <div class="faq-answer">You can download movie info PDFs after login.</div>
    </div>
  </div>

  <a href="index.php" class="back-link">⬅ Back to Home</a>

</body>
</html>