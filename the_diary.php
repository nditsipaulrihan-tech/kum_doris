<?php 
$name = $home =$error = '';
$num = 23751116915;

if(isset($_POST['send'])){
  if(empty($_POST['name'])){
    $error = "<center><span style='color:red; margin-bottom:8px;'>Name Required</span></center>";
  }else{
    $name = htmlspecialchars(trim(stripcslashes(strip_tags($_POST['name']))));
    if(!preg_match("/^[a-zA-Z-' ]*$/",$name)){
      $error = "<center><span style='color:red; margin-bottom:8px;'>Invalid Name</span></center>";
    }else{

    if(empty($_POST['home'])){
      $error = "<center><span style='color:red; margin-bottom:8px;'>Loction Required</span></center>";
    }else{
      $home = htmlspecialchars(trim($_POST['home']));
      if($home=='Other'){
        $text = "Hello Mme Doris, my name is {$name} and I'm located at a location not listed on your site. I wish to order copy of your book.";
        $message = urlencode($text);
        $send = "https://wa.me/{$num}?text={$message}";
        header("Location: $send");
        exit();
      }else{
        $text = "Hello Mme Doris, my name is {$name} and I'm located at {$home}. I wish to order copy of your book.";
        $message = urlencode($text);
        $send = "https://wa.me/{$num}?text={$message}";
        header("Location: $send");
        exit();
      }
    }
  }}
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
    @import url(./assets/css/books.css);
    @import url(./assets/css/form.css);
  </style>
  <title>The Diary</title>
</head> 
<body>
<?php 
  include('header.html');
?>
  
  <main>
    <section class="the">
      <div>
        <img src="./assets/img/th.png">
      </div>
      <div>
        <h2>The Diary She Never Wrote</h2>
        <p>She was not writing. She was living. <br>
          A Daughter's Tribute to the Mother Who Gave Everything She Never Got. It's available <b>Now in print and on Selar</b>
          <br>Author: Doris Mbeuh Kum</p>
          <button class="buy" data-link="https://selar.com/148147f1r7"><i class="fa-solid fa-shopping-bag"></i><b> Buy on Selar</b></button>
          <button type="button" id="Open" style="background: green;"><i class="fa-brands fa-whatsapp" ></i><b> Order Copy</b></button>         
        </div>
      </section>

    <form action="" class="dailog <?php if($error) echo 'active';?>" id="form" method="post">
        <?php echo $error;?>
        <div class="form-group">
        <label><b>Name:</b></label>
        <input type="text" class="input" name="name" value="<?php echo $name;?>" required>
        </div>
        <div class="form-group">
          <select name="home" class="input" required>
            <option value="">Select Location</option>
            <option value="<?php echo 'Yaounde';?>" <?= $home=='Yaounde'?'selected':'';?>>Yaounde</option>
            <option value="<?php echo 'Douala';?>" <?= $home=='Douala'?'selected':'';?>>Douala</option>
            <option value="<?php echo 'Bamenda';?>" <?= $home=='Bamenda'?'selected':'';?>>Bamenda</option>
            <option value="<?php echo 'Buea';?>" <?= $home=='Buea'?'selected':'';?>>Buea</option>
            <option value="<?php echo 'Other';?>" <?= $home=='Other'?'selected':'';?>>Other</option>
          </select>
        </div>
        <div class="confirm">
          <button style="background: red; color:white;" id="close" type="button">Cancel</button>
          <button type="submit" name="send">Submit</button>
        </div>
      </form>
        
    <section class="the-des">
      <h2>BOOK DESCRIPTION</h2>
      <p>Some mothers write diaries. Mine lived one. Every day from the 3am boots hitting the floor before sunrise, to the envelope divided carefully on the kitchen table, to the corn beer brewed on Saturdays and sold on Sundays, to the farm walked to at night to avoid the heat of the day she was writing a story she never had the time or the pen to put down. This book is that diary. It is the story of a girl who wanted to play football. Who reached for sisterhood twice and was turned away. Who built a house franc by franc and raised a daughter on a seasonal wage and a dream that she redirected not inward, toward a life of her own making but outward, toward the lives of her children. It is a book about mothers. About daughters. About the things we carry without knowing where they came from. About the flowers that deserve to be given while the one you love can still smell them. It is not a perfect book. It is an honest one. And somewhere inside it you will find your own mother.</p>
    </section>

    <section class="th-wh">
      <div>
        <h3>WHAT IS INSIDE</h3>
        <ul>
          <li>11 deeply personal chapters</li>
          <li>Reflection questions at the end of every chapter</li>
          <li>Blank diary pages at the back for the words you have been carrying</li>
        </ul>
      </div>
      <div>
        <h3>A NOTE FROM THE AUTHOR</h3>
        <p>
          "I was long convinced I would one day be an author. I always imagined I would write about accounting, finance, data, or research. But Mama you gave me no time for all that. Your life became my outline. Your voice became my pen. And the story you never wrote became the book I could not stop writing." <br>Doris Mbeuh Kum
        </p>
      </div>
      <div>
        <h3>WHO THIS BOOK IS FOR</h3>
        <p>
          This book is for every daughter who has watched her mother sacrifice in silence.
          For every mother whose story was lived but never recorded.
          For every person who still has time to give flowers and has not yet given them.
          For every African home where love was real but words were few.
          For everyone who has ever wondered what their mother wanted to be before she became their mother.
        </p>
      </div>
    </section>

    <section class="get">
      <h2>A NOTE FROM THE AUTHOR</h2>
      <p>
        "I was long convinced I would one day be an author. I always imagined I would write about accounting, finance, data, or research. But Mama you gave me no time for all that. Your life became my outline. Your voice became my pen. And the story you never wrote became the book I could not stop writing." <br> 
        <b>Doris Mbeuh Kum</b>
      </p>
      <h3>Get Your Copy</h3>
          <button class="buy" data-link="https://selar.com/148147f1r7"><i class="fa-solid fa-shopping-bag"></i><b> Buy on Selar</b></button>
          <button  class="cont-btn" data-subject="Order Book"><i class="fa-solid fa-book"></i><b> Order Physical Copy</b></button>
    </section>

    <section class="gallery">
      <div class="slider">
      <div class="item">
        <img src="./assets/img/1 (3).jpg">
      </div>
      <div class="item">
        <img src="./assets/img/1 (2).jpg">
      </div>
      <div class="item">
        <img src="./assets/img/1 (1).jpg">
      </div>
      <div class="item">
        <img src="./assets/img/1 (4).jpg">
      </div>
    </div>
    </section>
  </main>

  <?php 
    include('footer.html');
  ?>
  <script src="./assets/js/main.js"></script>
  <script>
    let open = document.getElementById("Open")
    let form = document.getElementById("form")
    let close = document.getElementById("close")

    open.addEventListener('click',()=>{
      form.classList.add('active')
    })

    close.addEventListener('click',()=>{
      form.classList.remove('active')
    })
  </script>
</body>
</html>



