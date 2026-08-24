<?php 
session_start();
include('verify.php');

$username = $error = $password = $cpassword = '';

if(isset($_POST['update_password'])){
  $info = isset($_POST['info']) ? trim($_POST['info']) : '';
    $pass = isset($_POST['password']) ? $_POST['password'] : '';
    $cpass = isset($_POST['cpassword']) ? $_POST['cpassword'] : '';

    if(!empty($info)){
      $info = trim($_POST['info']);
      $sql = "SELECT * FROM admin WHERE email='$info';";
      $result = mysqli_query($conn, $sql);
      
      if($result){
       if(!empty($pass)){
        $pass = $_POST['password'];
        if(strlen($pass)<6 || strlen($pass)>10){
        $error = "<center><span>Password must be between 6-10 characters</span></center>";
      } elseif (empty($cpass)){
        $error = "<center><span>Confirm Password</span></center>";
      } else{
        $cpass = $_POST['cpassword'];
      if ($cpass !== $pass){
        $error = "<center><span>Incorrect Password</span></center>";
      } else{
        $hpass = password_hash($pass, PASSWORD_BCRYPT);
        $sqli = "UPDATE admin SET password='$hpass' WHERE email='$info';";
        mysqli_query($conn, $sqli);
        mysqli_close($conn);
        echo "<script>alert('Password updated successfully');</script>";
      }
       }} else{
        $error = "<center><span>Input New Password</span></center>";
       }
      }else{
        $error = "<center><span>User Not Found</span></center>";
      }
      }else{
        $error = "<center><span>Email Required</span></center>";
      }}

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
    @import url(./assets/css/profile.css);
  </style>
  <title>Dash Board</title>
</head>
<body>
  <i class="fa-solid fa-bars" id="bars"></i>
  <section>

    <?php include('./navigation.php');?>

    <main>

      <form action="" method="post">

      <h2>Update Password</h2>

      <?php echo $error;?>

        <div class="form-group">
          <label for=""><b>Email</b></label>
          <input type="text" name="info" class="input" placeholder="example@email.com" value="<?php echo htmlspecialchars($username); ?>" required>
        </div>

        <div class="form-group">
          <label for=""><b>New Password</b></label>
          <input type="password" class="input" name="password" id="current_password" placeholder="Current Password" value="<?php echo htmlspecialchars($password); ?>" required>
          <label for=""><input type="checkbox" name="show_current" id="show"> Show Password</label>
        </div>

        <div class="form-group">
          <label for=""><b>Confirm Password</b></label>
          <input type="password" class="input" name="cpassword" id="new_password" placeholder="New Password" required>
          <label for=""><input type="checkbox" name="show_new" id="cshow"> Show Password</label>
        </div>
        
        <button type="submit" name="update_password">Update Password</button>
      </form>
    </main>
  </section>
  <?php include('./footer.php');?>

  <script src="./assets/js/main.js"></script>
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

let a = document.getElementById('show')
let b = document.getElementById('cshow')
let aa = document.querySelector("input[name='password']")
let bb = document.querySelector("input[name='cpassword']")

show(a, aa)
show(b, bb)

  </script>
</body>
</html>