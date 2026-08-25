<?php
session_start();
$name = $email = $subject = $message = $error = '';

if(isset($_POST['send'])){
  if(empty($_POST['name'])){
    $error = "<center><span style='color:red; margin-bottom:8px;'>Name Reaquired</span></center>";
  }else{
    $name = trim(stripcslashes($_POST['name']));
    if(!preg_match("/^[a-zA-Z-' ]*$/",$name)){
      $error = "<center><span style='color:red; margin-bottom:8px;'>Invalid Name</span></center>";
    }elseif (empty($_POST['email'])){
      $error = "<center><span style='color:red; margin-bottom:8px;'>Email Required</span></center>";
    }else{
      $email = trim($_POST['email']);
      if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "<center><span style='color:red; margin-bottom:8px;'>Invalid Email</span></center>";
      }elseif(empty($_POST['subject'])){
        $error = "<center><span style='color:red; margin-bottom:8px;'>Subject Required</span></center>";
      }else{
        $subject = $_POST['subject'];

        if (strlen($_POST['message'])<6) {
          $error = "<center><span style='color:red; margin-bottom:8px;'>Massage must be more than 6 chars</span></center>";
        }else{
          $message = trim(stripslashes($_POST['message']));

          // mail sending

          $to = "dorismbeuhkum@gmail.com";
          $from = $subject;
          $headers = "From: $from\r\nReply-To: $email\r\n";
          $body = "Name: $name\nEmail: $email\nSubject: $subject\nMessage:\n$message";

          if(mail($to, "New Contact: $from", $body, $headers)){

              $_SESSION['yes'] = 'yes';
              header("Location: thanks.php");
              exit();

          } else {
              echo "<script>alert('Mail not sent');</script>";
          }
        }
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
  <link rel="shortcut icon" href="./assets/img/icon.png" type="image/x-icon">
  <link rel="stylesheet" href="./assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <style>
    @import url(./assets/css/free_contact.css);
  </style>
  <title>Contact</title>
</head>
<body>
  <?php 
    include('header.html');
  ?>

  <main>
    <div class="contact">
      <h2>Let's Talk</h2>
      <p>Whether you are a student who needs research help, a professional seeking clarity, or an organization looking for a speaker I would love to hear from you.</p>
      <form class="form-c" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" novalidate>

        <?php echo $error;?>
  
          <label for="name"><b>Full Name</b></label><br>
          <input type="text" name="name" id="name" placeholder="Enter your name" value="<?php echo htmlspecialchars($name);?>"  required><br>
          <label for="email"><b>Email</b></label><br>
          <input type="email" name="email" id="email" placeholder="example@gmail.com" value="<?php echo htmlspecialchars($email);?>" required><br>
        
        <select name="subject" id="subject" title="Subject" required>
          <option value="">Subject</option>
          <option value="<?php echo 'Research Assistant';?>" <?= $subject=='Research Assistant'?'selected':''; ?>>Research Assistant</option>
          <option value="<?php echo 'Clarity Coach';?>" <?= $subject=='Clarity Coach'?'selected':''; ?>>Clarity Coach</option>
          <option value="<?php echo 'Speaking Enquiry';?>" <?= $subject=='Speaking Enquiry'?'selected':''; ?>>Speaking Enquiry</option>
          <option value="<?php echo 'Order Book';?>" <?= $subject=='Order Book'?'selected':''; ?>>Order Book</option>
          <option value="<?php echo 'Other Services';?>" <?= $subject=='Other Services'?'selected':''; ?>>Other Services</option>
        </select><br>
        <textarea style="resize: none;" name="message" id="message" rows="10" placeholder="Type Message Here..." required><?php echo htmlspecialchars($message);?></textarea><br>
        <input type="hidden" name="_next" value="https://kumdoris.com/thanks.php">
        <button type="submit" name="send"><i class="fa-solid fa-envelope"></i><b> Send Message</b></button>
      </form>
    </div>
  </main>

  <?php 
    include('footer.html');
  ?>
  <script src="./assets/js/main.js"></script>
</body>
</html>

