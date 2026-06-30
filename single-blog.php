<?php 
    include("database.php");

    if (!isset($_GET["id"])) {
    die("Post ID is missing.");
}

$post_id = (int) $_GET["id"];

$sql = "SELECT
            posts.id,
            posts.title,
            posts.content,
            posts.excerpt,
            posts.image,
            posts.second_image,
            posts.category,
            posts.publish_date,
            posts.event_name,
            authors.name AS author_name,
            authors.role AS author_role,
            authors.image AS author_image
        FROM posts
        JOIN authors
        ON posts.author_id = authors.id
        WHERE posts.id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $post_id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$post = mysqli_fetch_assoc($result);

if (!$post) {
    die("Post was not found.");
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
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

<main class="single-blog-page">

    <section class="single-blog-header">
        <div class="single-blog-container">
            <div class="single-blog-breadcrumbs">
                <a href="index.php">Resources</a>
                <span>
                    <?= htmlspecialchars($post["title"]); ?>
                </span>
            </div>

            <p class="single-blog-date">
             <?= date("F j, Y", strtotime($post["publish_date"])); ?>
            </p>

            <div class="single-blog-title-content">
                <h1 class="single-blog-title">
                <?= htmlspecialchars($post["title"]); ?>
                </h1>
                <button class="copy-link-button" type="button">
                    <img class="link-icon" src="images/link-icon.svg" alt="">
                    <span>Copy link</span>
                </button>
            </div>

            <div class="single-blog-author">
                <img
                    class="single-blog-author-image" src="<?= htmlspecialchars($post["author_image"]); ?>" alt="">
                <div class="single-blog-author-info">
                    <p class="single-blog-author-name">
                        <?= htmlspecialchars($post["author_name"]); ?>
                    </p>
                    <p class="single-blog-author-role"><?= htmlspecialchars($post["author_role"]); ?></p>
                </div>
            </div>
        </div>
    </section>


    <article class="single-blog-article">
        <div class="single-blog-content">
            <p class="single-blog-paragraph">
                <?= nl2br(htmlspecialchars($post["excerpt"])); ?>
            </p>
                <img class="single-blog-main-image" src="images/<?= htmlspecialchars($post["image"]); ?>" alt="<?= htmlspecialchars($post["title"]); ?>">            <div class="single-blog-content">
                <p>
                    Wanna learn more about Wi-Co?
                </p>
                <a class="single-blog-link" href="https://wlanprofessionals.com/testing-usb-c-cables-they-are-not-all-the-same/">
                    Why Wi-Co Matters: Reflections from Washington, DC
                </a>
            
            <p class="single-blog-paragraph">
                <?= nl2br(htmlspecialchars($post["content"])); ?>
            </p>

            <?php if (!empty($post["second_image"])): ?>
                <img
                    class="single-blog-second-image"
                    src="images/<?= htmlspecialchars($post["second_image"]); ?>"
                    alt="<?= htmlspecialchars($post["title"]); ?>">
            <?php endif; ?>
            
        </div>
        
    </article>
</main>

  <section class="search-section">
    <div>
      <h3>Search the resource library</h3>
      <p>Search by topic, presenter, keyword, or <br> content type.</p>
      
        <form class="blog-search" action="" method="post">
          <img src="images/MagnifyingGlass.svg" alt="">
            <input
                class="blog-search-input"type="search"name="search" placeholder='Search by topic, presenter, or keyword — e.g. "Wi-Fi 7" or "Mike Albano"'aria-label="Search blog posts">
        </form>
    </div>
  </section>

  <footer>
  <div class="footer-content">
    <p class="footer-text">© 2026 Wireless LAN Professionals. All rights reserved.</p>
    <div class="footer-icons">
      <img src="images/twitter-icon.svg" alt="">
      <img src="images/youtube-icon.svg" alt="">
      <img src="images/linkedin-icon.svg" alt="">
    </div>
  </div>
</footer>
  
</body>
</html>