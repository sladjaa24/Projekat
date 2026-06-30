<?php

include("database.php");

$sql = "SELECT 
            posts.id,
            posts.title,
            posts.excerpt,
            posts.image,
            posts.category,
            posts.event_name,
            posts.publish_date,
            authors.name AS author_name,
            authors.role AS author_role,
            authors.image AS author_image
        FROM posts
        JOIN authors
        ON posts.author_id = authors.id
        ORDER BY posts.publish_date DESC";

$result = mysqli_query($conn, $sql);

?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blog</title>
  <link rel="stylesheet" href="style.css">

</head>
<body>

  <header>
  <div class="header-info"> 
      <img src="images/logo.jpg" alt="">
      <a class="blogs-button" href="index.php">Blogs</a>
      <a class="new-blog-button" href="create-new-blog.php">
            Create a new blog
      </a>
  </div>
</header>

  <section class="hero-section">
    <div class="hero-content">
        <h1 class="hero-title">
            The Wi-Fi knowledge engine.
        </h1>
        <p class="hero-description">
            A decade of presentations, articles, podcasts, and more —
            <br>
            searchable in one place. Built by Wi-Fi pros, for Wi-Fi pros.
        </p>

        <form class="blog-search" action="" method="post">
          <img src="images/MagnifyingGlass.svg" alt="">
            <input
                class="blog-search-input"type="search"name="search" placeholder='Search by topic, presenter, or keyword — e.g. "Wi-Fi 7" or "Mike Albano"'aria-label="Search blog posts">
        </form>

        <div class="blog-filters">

            <button class="blog-filters-button" type="button">
                Videos
            </button>
            <button class="blog-filters-button" type="button">
                Blogs
            </button>
            <button class="blog-filters-button" type="button">
                Podcasts
            </button>
            <button class="blog-filters-button" type="button">
                Whitepapers
            </button>
            <button class="blog-filters-button" type="button">
                #WLPC Videos
            </button>
        </div>
    </div>
</section>


<section class="blog-posts-section">
  <div class="blog-posts-grid">

      <?php while ($post = mysqli_fetch_assoc($result)): ?>

        <a class="post-card" href="single-blog.php?id=<?= (int) $post["id"]; ?>" >
            <div class="blog-post-card">
                <img
                    class="blog-post-image"
                    src="images/<?= htmlspecialchars($post["image"]); ?>"
                    alt="<?= htmlspecialchars($post["title"]); ?>"
                >
                <div class="blog-post-card-content">
                    <h2 class="blog-post-card-title">
                        <?= htmlspecialchars($post["title"]); ?>
                    </h2>
                    <p class="blog-post-card-text">
                        <?= htmlspecialchars($post["excerpt"]); ?>
                    </p>
                    <p class="blog-post-category">
                        <?= htmlspecialchars($post["category"]); ?>
                    </p>
                </div>
                <div class="blog-post-footer-info">
                    <div class="event-location">
                        <img
                            src="images/CalendarBlank.svg"
                            alt=""
                        >
                        <p>
                            <?= htmlspecialchars($post["event_name"]); ?>
                        </p>
                    </div>
                    <p class="blog-post-date">
                        <?= date("F j, Y", strtotime($post["publish_date"])); ?>
                    </p>
                </div>
            </div>
        </a>
    <?php endwhile; ?>
  </div>
</section>
    
<footer>
  <div class="footer-content">
    <p class="footer-text"> 2026 Wireless LAN Professionals. All rights reserved.</p>
    <div class="footer-icons">
      <img src="images/twitter-icon.svg" alt="">
      <img src="images/youtube-icon.svg" alt="">
      <img src="images/linkedin-icon.svg" alt="">
    </div>
  </div>
</footer>

</body>
</html>


