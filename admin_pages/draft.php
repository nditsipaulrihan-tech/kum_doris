<?php 
session_start();
include('verify.php');

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if (!empty($search)) {
    $safe_search = mysqli_real_escape_string($conn, $search);
    // Search posts matching title or description
    $sql = "SELECT * FROM draft WHERE title LIKE '%{$safe_search}%' OR post_desc LIKE '%{$safe_search}%' ORDER BY id DESC;";
} else {
    // Default fetch all posts (newest first)
    $sql = "SELECT * FROM draft ORDER BY id DESC;";
}

$post = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="./assets/img/icon.png" type="image/x-icon">
  <link rel="stylesheet" href="./assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <style>
    @import url(./assets/css/post.css);
  </style>
  <title>Dash Board - Blog Posts</title>
</head>
<body>
  <i class="fa-solid fa-bars" id="bars"></i>
  <section>

    <?php include('navigation.php');?>

    <main>
      <!-- SEARCH CONTROL BAR -->
      <div class="top-bar">
        <form action="" method="GET" class="search-form">
          <div class="search-box">
            <input type="text" name="search" placeholder="Search by title or content..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
            <?php if (!empty($search)): ?>
              <a href="blog_post.php" class="reset-btn"><i class="fa-solid fa-rotate-left"></i> Reset</a>
            <?php endif; ?>
          </div>
        </form>
      </div>

      <!-- POSTS GRID -->
      <div class="posts-grid">
        <?php 
        if ($post && mysqli_num_rows($post) > 0) {
            foreach ($post as $p) { 
                // Ensure image path is properly targeted
                $img_path = (strpos($p['img_url'], 'uploads/') === 0) ? $p['img_url'] : 'uploads/' . $p['img_url'];
                
                echo "
                <div class='post'>
                  <div class='post-img'>
                    <img src='" . htmlspecialchars($img_path) . "' alt='Post Image' onerror=\"this.src='./img/logom.png'\">
                  </div>
                  <h3>" . htmlspecialchars($p['title']) . "</h3>
                  <span class='pph' style='background:brown'>Draft</span>
                  <div class='bloga'>
                    <div class='desc'>
                      <p>" . htmlspecialchars($p['post_desc']) . "</p>
                      <small><i class='fa-regular fa-clock'></i> " . htmlspecialchars($p['drafted']) . "</small>
                    </div>
                    <div class='btn'>
                      <a href='d_preview.php?id={$p['id']}'><button type='button'>View</button></a>
                    </div>
                  </div>
                </div>";
            }
        } else {
            echo "<div class='no-results'><i class='fa-solid fa-magnifying-glass'></i> No posts found matching your search.</div>";
        }
        ?>
      </div>
    </main>

  </section>

  <?php include('./footer.php');?>

  <script src="./assets/js/main.js"></script>
</body>
</html>
<?php mysqli_close($conn); ?>