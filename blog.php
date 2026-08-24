<?php 
// session_start();
include './admin_pages/connection.php';

$sql = "SELECT * FROM post ORDER BY id DESC;";
$result = mysqli_query($conn, $sql);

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
    @import url(./assets/css/blog.css);
  </style>
  <title>Blog</title>
</head>
<body>
  <?php 
    include('header.html');
  ?>

  <main>
    <div class="main">    
      <?php
      if ($result && mysqli_num_rows($result) > 0) {
          while ($a = mysqli_fetch_assoc($result)) {
              $img_path = (strpos($a['img_url'], 'uploads/') === 0) ? $a['img_url'] : './admin_pages/uploads/' . $a['img_url'];
              
              echo "
              <div class='post'>
                <h3>" . htmlspecialchars($a['title']) . "</h3>
                <div class='etc'>
                  <div class='img'>
                    <img src='" . htmlspecialchars($img_path) . "' alt='Post Image' onerror=\"this.src='../img/logom.png'\">
                  </div>
                  <div class='bloga'>
                    <p class='desc'>" . htmlspecialchars($a['post_desc']) . "</p>
                    <a href='./article.php?post_id={$a['id']}'>Read Article <i class='fa-solid fa-arrow-right'></i></a>
                  </div>
                </div>
              </div>";
          }
      } else {
          echo "<p style='background: white; padding: 20px; border-radius: 0.8rem; text-align: center; grid-column: 1 / -1;'>No articles published yet.</p>";
      }

      if ($result) mysqli_free_result($result);
      mysqli_close($conn);
      ?>
    </div>
  </main>

  <?php 
    include('footer.html');
  ?>
  <script src="./assets/js/main.js"></script>
</body>
</html>

