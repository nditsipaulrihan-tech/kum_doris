<?php
session_start();

if(!isset($_SESSION['yes'])){
  header("Location: contact.php");
  exit();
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

    .thanksss{
        justify-items: center;
        margin: 8% 0;
    }

    .thanks{
      margin: 8px;
      background: oldlace;
      box-shadow: 0 4px 10px black;
      font-size: 1.2rem;
      width: 30%;
      border-radius: 0.6rem;
      position: relative;
      text-align: center;
      width: 80%;
      padding: 5% 0; 
    }
    .thanks button{
      color: white;
      background: rgb(176, 136, 96);
      margin: 8px 0;
      width: 50%;
      padding: 8px;
      border: none;
      border-radius: 0.6rem;
    }

    @media (max-width: 768px){
      .thanksss{
        margin: 8% 0;
      }
    }

    @media (max-width: 480px){
      thanks h2{
        padding: 4px;
      }
    }

  </style>
  <title>Thanks</title>
</head>

<body>
<?php 
  include('header.html');
?>
  
  <main class="thanksss">
    <section class="thanks">
      <h2>
        Thank You For Contacting Us!<br>
        We Will Get Back To You, Soon As Possible.
      </h2><br>
      <button id="g57s"><i class="fa-solid fa-home"></i><b> Go Back To Home Page</b></button>
    </section>
  </main>

  <?php 
    include('footer.html');
  ?>
  <script src="./assets/js/main.js"></script>
</body>
</html>


