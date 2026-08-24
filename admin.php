<?php
session_start();

include 'admin_pages/connection.php';

$error = $info = $pass = '';

if (isset($_POST['send'])) {
  $info = isset($_POST['info']) ? trim($_POST['info']) : '';
  $pass = isset($_POST['zpassword']) ? $_POST['zpassword'] : '';

  if (!empty($info)) {

    $sql = "SELECT * FROM admin WHERE email='$info';";
    $result = mysqli_query($conn, $sql);

    if($result){
      $rows = mysqli_fetch_assoc($result);

    if (!empty($rows)) {
      $row = $rows;

      if ($row) {

        if (password_verify($pass, $row['password'])) {
          $_SESSION['name'] = $row['name'];
          $_SESSION['email'] = $row['email'];

          if (empty($error)) {
            mysqli_close($conn);
            header("Location: admin_pages/blog_post.php");
            exit();
          }
        } else {
          $error = "<span>Incorrect Password</span>";
        }

      } 
    }else{$error = "<center><span>User Not Found</span></center>";}

    }
  } else {
    $error = "<center><span>Email Required</span></center>";
  }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="./assets/img/icon.png" type="image/x-icon">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="./assets/css/style.css">
  <style>
    @import url(./assets/css/login.css);
  </style>
  <title>Log In</title>
</head>

<body>
  <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">

  <center><img src="assets/img/logom.png" height="100"></center>
  

    <h2>Connection</h2>

    <?php echo $error; ?>

    <div class="formg">
      <label for=""><b>Email:</b></label>
      <input type="email" class="input" name="info" placeholder="example@gmail.com" value="<?php echo htmlspecialchars($info); ?>">
    </div>

    <div class="formg">
      <label for=""><b>Password:</b></label>
      <input type="password" class="input" name="zpassword" placeholder="Password" id="lshow" maxlength="10" minlength="6">
      <label for=""><input type="checkbox" name="" id="zshow">Show</label>
    </div>

    <button type="submit" name="send"><i class="fa-solid fa-user"></i> Log In</button><br><br>
  </form>

  <script>
    function show(x,y) {
  x.addEventListener('click', ()=>{
    if(x.checked){
      y.type = "text"
    }else{
      y.type = "password"
    }
  })
  
}

let a = document.getElementById('zshow')
let aa = document.querySelector("input[name='zpassword']")

show(a, aa)
  </script>
</body>

</html>