<?php 
session_start();
include './admin_pages/connection.php';

$user = $comment = $error = '';

if (empty($_GET['post_id'])) {
    header("Location: blog.php");
    exit();
} else {
    $id = intval($_GET['post_id']);

    // Fetch post details directly from DB using post_id (More reliable than relying solely on $_SESSION)
    $stmt_post = mysqli_prepare($conn, "SELECT * FROM post WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt_post, "i", $id);
    mysqli_stmt_execute($stmt_post);
    $result_post = mysqli_stmt_get_result($stmt_post);

    if ($post_data = mysqli_fetch_assoc($result_post)) {
        $title = htmlspecialchars($post_data['title']); 
        $desc = htmlspecialchars($post_data['post_desc']); 
        $time = htmlspecialchars($post_data['uploaded']); 
        $p_i = htmlspecialchars($post_data['paragraph_i']); 
        $p_ii = !empty($post_data['paragraph_ii']) ? "<p>" . htmlspecialchars($post_data['paragraph_ii']) . "</p>" : ""; 
        $p_iii = !empty($post_data['paragraph_iii']) ? "<p>" . htmlspecialchars($post_data['paragraph_iii']) . "</p>" : ""; 
        $p_note = !empty($post_data['post_note']) ? "<blockquote>" . htmlspecialchars($post_data['post_note']) . "</blockquote>" : ""; 
        
        $img_raw = $post_data['img_url'];
        $img = (strpos($img_raw, 'uploads/') === 0) ? $img_raw : './admin_pages/uploads/' . $img_raw;
    } else {
        // Fallback to session if direct fetch fails
        $title = isset($_SESSION['title']) ? $_SESSION['title'] : 'Post'; 
        $desc = isset($_SESSION['post_desc']) ? $_SESSION['post_desc'] : ''; 
        $time = isset($_SESSION['uploaded']) ? $_SESSION['uploaded'] : ''; 
        $p_i = isset($_SESSION['paragraph_i']) ? $_SESSION['paragraph_i'] : ''; 
        $p_ii = !empty($_SESSION['paragraph_ii']) ? "<p>{$_SESSION['paragraph_ii']}</p>" : ""; 
        $p_iii = !empty($_SESSION['paragraph_iii']) ? "<p>{$_SESSION['paragraph_iii']}</p>" : ""; 
        $p_note = !empty($_SESSION['post_note']) ? "<blockquote>{$_SESSION['post_note']}</blockquote>" : ""; 
        $img = isset($_SESSION['img_url']) ? $_SESSION['img_url'] : '';
    }
    mysqli_stmt_close($stmt_post);

    // Fetch comments for this post
    $sql = "SELECT * FROM comments WHERE post_id = ?";
    $stmt_com = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt_com, "i", $id);
    mysqli_stmt_execute($stmt_com);
    $com = mysqli_stmt_get_result($stmt_com);
}

// Handle Comment Submission
if (isset($_POST['send'])) {
    if (empty($_POST['comment']) || empty($_POST['info'])) {
        $error = "<span style='color: red;'>Input username and comment</span>";
    } else {
        $user = mysqli_escape_string($conn, htmlspecialchars($_POST['info']));
        $comm = mysqli_escape_string($conn, htmlspecialchars($_POST['comment']));
        
        $insert_sql = "INSERT INTO comments (post_id, username, p_com) VALUES (?, ?, ?)";
        $stmt_insert = mysqli_prepare($conn, $insert_sql);
        mysqli_stmt_bind_param($stmt_insert, "iss", $id, $user, $comm);
        mysqli_stmt_execute($stmt_insert);
        mysqli_stmt_close($stmt_insert);

        header("Location: article.php?post_id=" . $id);
        exit();
    }
}
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./assets/css/style.css">
  <link rel="shortcut icon" href="./assets/img/icon.png" type="image/x-icon">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <style>
    @import url(./assets/css/article.css);
    @import url(./assets/css/form2.css);
  </style>
  <title><?php echo $title; ?></title>
</head>
<body>

  <?php include('header.html'); ?>

  <main>
    <article class="blog_post">
      <a href="./blog.php"><i class="fa-solid fa-arrow-left"></i> Back to Blog</a>
      <h2><?php echo $title; ?></h2>
      
      <div class="bpost">
        <div class="img-container">
          <img src="<?php echo $img; ?>" alt="Post Image" onerror="this.src='../img/logom.png'">
        </div>
        <div class="post-meta-desc">
          <p class="meta-time"><i class="fa-regular fa-clock"></i> Published on <?php echo $time; ?></p>
        </div>
      </div>

      <div class="post-content">
        <p><?php echo $p_i; ?></p>
        <?php echo $p_ii; ?>
        <?php echo $p_iii; ?>
        <?php echo $p_note; ?>
      </div>
    </article>

    <section class="blog_com">
      <div class="comments">
        <h3>Comments</h3>
        <div class="com-list">
          <?php 
          if ($com && mysqli_num_rows($com) > 0) {
              foreach ($com as $c) { 
                  echo "<div class='com'>";
                  echo "<h5>" . htmlspecialchars($c['username']) . "</h5>";
                  echo "<p>" . htmlspecialchars($c['p_com']) . "</p>";
                  echo "</div>";
              }
          } else {
              echo "<p style='color: #666; text-align: center; padding: 10px;'>No comments yet. Be the first to comment!</p>";
          }
          ?> 
        </div>
      </div>
      
      <div class="btn-container">
        <button type="button" id="come">Add Comment</button>
      </div>

      <form class="dailog <?php if (!empty($error)) echo 'active'; ?>" id="myForm" action="" method="post">
        <h3>Leave a Comment</h3>
        <?php echo $error; ?>
        
        <div class="formg">
          <label><b>Username:</b></label>
          <input type="text" class="input" name="info" pattern="[a-z_]+" title="only lowercase letters and '_' are allowed" placeholder="username" value="<?php echo htmlspecialchars($user); ?>" required>
        </div>
        
        <div class="formg">
          <label><b>Comment:</b></label>
          <textarea name="comment" class="input" id="asd" placeholder="Enter your comment" required><?php echo htmlspecialchars($comment); ?></textarea>
        </div>
        
        <button type="submit" name="send"><i class="fa-solid fa-comment"></i> Post Comment</button>
      </form>
    </section>
  </main>
  
  <?php include('footer.html'); ?>
  
  <script src="./assets/js/script.js"></script>
  <script>
    // Toggle comment form visibility
let comBtn = document.getElementById("come");
let form = document.getElementById("myForm");

if (comBtn && form) {
  // 1. If PHP opened the modal due to an error, set button text to "Cancel" on page load
  if (form.classList.contains("active")) {
    comBtn.textContent = "Cancel";
  }

  // 2. Click event to toggle open / close
  comBtn.addEventListener("click", () => {
    if (form.classList.contains("active")) {
      form.classList.remove("active");
      comBtn.textContent = "Add Comment";
    } else {
      form.classList.add("active");
      comBtn.textContent = "Cancel";
    }
  });
}
 

    // Restrict username to lowercase & underscores
    const usernameInput = document.querySelector('input[name="info"]');
    if (usernameInput) {
      usernameInput.addEventListener('input', e => {
        e.target.value = e.target.value.toLowerCase().replace(/[^a-z_]/g, '');
      });
    }

    // Auto-resize textarea height
    document.addEventListener("DOMContentLoaded", function () {
  function sizing() {
    this.style.height = 'auto';
    // Ensures the height is AT LEAST 50px, or larger if text fills it up
    let newHeight = Math.max(50, this.scrollHeight);
    this.style.height = newHeight + 'px';
  }

  let textarea = document.querySelector('#asd');
  if (textarea) {
    sizing.call(textarea); // Set initial 50px height on load
    textarea.addEventListener('input', sizing); // Auto-expand when typing
  }
});

  </script> 
</body>
</html>