<?php

include("database.php");

$error_message = "";

$authors_sql = "SELECT id, name
                FROM authors
                ORDER BY name ASC";

$authors_result = mysqli_query($conn, $authors_sql);


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"]);
    $content = trim($_POST["content"]);
    $excerpt = trim($_POST["excerpt"]);
    $category = trim($_POST["category"]);
    $publish_date = $_POST["publish_date"];
    $author_id = (int) $_POST["author_id"];
    $event_name = trim($_POST["event_name"]);


    if (
        empty($title) ||
        empty($content) ||
        empty($publish_date) ||
        empty($author_id)
    ) {
        $error_message = "Please fill in all required fields.";
    }
    elseif (
        !isset($_FILES["image"]) ||
        $_FILES["image"]["error"] !== UPLOAD_ERR_OK
    ) {
        $error_message = "Please select a blog image.";
    }
    else {
        $original_image_name = $_FILES["image"]["name"];
        $image_extension = strtolower(
            pathinfo($original_image_name, PATHINFO_EXTENSION)
        );

        $allowed_extensions = [
            "jpg",
            "jpeg",
            "png",
            "webp"
        ];

        if (!in_array($image_extension, $allowed_extensions)) {
            $error_message =
                "Only JPG, JPEG, PNG and WEBP images are allowed.";

        }
        else {
            $image_name =
                uniqid("blog-", true) . "." . $image_extension;
            $image_path = "images/" . $image_name;
            $image_uploaded = move_uploaded_file(
                $_FILES["image"]["tmp_name"],
                $image_path
            );

            if (!$image_uploaded) {
                $error_message = "Image upload failed.";
            }
            else {
            $sql = "INSERT INTO posts ( title, content, excerpt, image, category, publish_date, author_id, event_name)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = mysqli_prepare($conn, $sql);

                mysqli_stmt_bind_param(
                    $stmt, "ssssssis", $title, $content, $excerpt, $image_name, $category, $publish_date, $author_id, $event_name );
                mysqli_stmt_execute($stmt);

                header("Location: index.php");
                exit;
        }
     }
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create a new blog</title>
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

<section class="new-blog-section">
    <main class="create-new-blog-page">
        <div class="create-blog-container">
            <h1 class="create-blog-title">
                Create a new blog
            </h1>

            <?php if (!empty($error_message)): ?>
                <p class="create-blog-error">
                    <?= htmlspecialchars($error_message); ?>
                </p>
            <?php endif; ?>

            <form
                class="create-blog-form" action="create-new-blog.php" method="post" enctype="multipart/form-data" >
                <div class="form-group">
                    <label for="title"> Blog title </label>
                    <input type="text" id="title" name="title" required>
                </div>

                <div class="form-group">
                    <label for="excerpt"> Short description </label>
                    <textarea id="excerpt" name="excerpt" rows="4"> </textarea>
                </div>

                <div class="form-group">
                    <label for="content">
                        Blog content
                    </label>

                    <textarea id="content" name="content" rows="12" required
                    ></textarea>

                </div>

                <div class="form-group">
                    <select id="category" name="category" required>
                        <option value="">
                        Choose a category
                        </option>

                        <option value="RF design">
                            RF design
                        </option>

                        <option value="Network design">
                            Network design
                        </option>

                        <option value="Wi-Fi standards">
                            Wi-Fi standards
                        </option>
                       
                    </select>
                </div>

                <div class="form-group">
                    <label for="event_name"> Event </label>
                    <input type="text" id="event_name" name="event_name" placeholder="Phoenix 2024" >
                </div>

                <div class="form-group">
                    <label for="publish_date"> Publish date </label>
                    <input type="date" id="publish_date" name="publish_date" required >
                </div>

                <div class="form-group"> <label for="author_id"> Author </label>
                    <select id="author_id" name="author_id" required >
                        <option value="">
                            Choose an author
                        </option>

                        <?php while (
                            $author = mysqli_fetch_assoc($authors_result)
                        ): ?>
                            <option value="<?= (int) $author["id"]; ?>">
                                <?= htmlspecialchars(
                                    $author["name"]
                                ); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>


                <div class="form-group">
                    <label for="image"> Blog image </label>
                    <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" required >
                </div>
                <button class="create-blog-submit" type="submit"> Create blog </button>
            </form>
        </div>
    </main>
</section>
</body>
</html>


