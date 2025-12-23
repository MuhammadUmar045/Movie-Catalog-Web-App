<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Movie Blogs - CineScope</title>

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
      line-height: 1.6;
      padding: 40px 20px;
    }

    h1 {
      text-align: center;
      font-size: 2.5rem;
      margin-bottom: 30px;
      color: var(--accent-color);
      letter-spacing: 1px;
    }

    .blog-container {
      max-width: 800px;
      margin: 0 auto;
    }

    .blog {
      background: var(--card-bg);
      border-radius: var(--border-radius);
      padding: 25px 30px;
      margin-bottom: 25px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
      transition: transform 0.3s ease;
    }

    .blog:hover {
      transform: translateY(-5px);
    }

    .blog h2 {
      margin-top: 0;
      font-size: 1.75rem;
      color: white;
      margin-bottom: 10px;
    }

    .blog p {
      font-size: 1rem;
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

  <h1>📰 Movie Blogs</h1>

  <div class="blog-container">
    <div class="blog">
      <h2>🎬 Must-Watch Movies of 2025</h2>
      <p>Discover the most anticipated blockbusters of the year, from sci-fi epics to indie gems.</p>
    </div>

    <div class="blog">
      <h2>🍿 How Movie Ratings Influence Viewers</h2>
      <p>Why are user ratings important and how they help shape the movie experience.</p>
    </div>
  </div>

  <a href="index.php" class="back-link">⬅ Back to Home</a>

</body>
</html>