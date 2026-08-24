
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="./assets/img/icon.png" type="image/x-icon">
  <link rel="stylesheet" href="./assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <style>
    @import url(./assets/css/home_about.css);
  </style>
  <title>Home</title>
</head>
<body>
  <?php 
    include('header.html');
  ?>
  
  <main>
    <section class="hero">
      <h1>She was not writing. She was living.</h1>
      <p>A daughter's tribute to a mother who gave everything she never got.</p><p>A practical guide for ambitious people tired of working hard and going nowhere.
      </p>
      <div>
        <button class="click" value="free.php"><i class="fa-solid fa-chalkboard-user"></i><b> Get Free Clarity Guides</b></button>
        <select onchange="goToPage(this)">
          <option><b>Explore The Books</b></option>
          <option value="diary.php"><b>The Diary She Never Wrote</b></option>
          <option value="clarity.php"><b>Clarity Before Hustle</b></option>
        </select>
        <button class="click" value="services.php"><i class="fa-solid fa-handshake"></i><b> Work With Me</b></button>
      </div>
    </section>

    <section class="about-snap">
      <div>
        <img src="./assets/img/1.jpg">
      </div>
      <div class="e">
        <h2>ABOUT SNAPSHOT</h2>
        <p><b>My name is Kum Doris Mbeuh.</b><br>
          I am a daughter, an author, a researcher, and a guide for ambitious people finding their direction, their voice, and their place in the world.
        </p>
        <button class="click" value="about.php"><i class="fa-brands fa-readme"></i><b> Read My Full Story</b></button>
      </div>
    </section>

    <section class="my-books">
        <div class="mbl">
          <h2>The Diary She Never Wrote</h2>
          <img src="./assets/img/th.png">
          <p>She was not writing. She was living. A daughter's tribute to the mother who gave everything she never got. Available now in print and on Selar.
          </p>
          <button class="click" value="diary.php"><i class="fa-brands fa-get-pocket"></i><b> Get Your Copy</b></button>
        </div>
        <div class="mbr">
          <h2>Clarity Before Hustle</h2>
          <img src="./assets/img/ch.jpg">
          <p>Stop hustling in confusion. Start building with direction. Written for every ambitious person who is tired of working hard and going nowhere.</p>
          <button class="click" value="clarity.php"><i class="fa-brands fa-get-pocket"></i><b> Get Your Copy</b></button>
        </div>

    </section>

    <section class="testimony">
      <h2>What readers are saying</h2>
      <p>"Your book is a life changer. That is what I needed all these years."</p>
      <p>"It is like you know what I am going through. Before I go through the book I will be a better version of myself."</p>
    </section>

    <section class="free-r">
      <p>Not sure where to start? Start here.
        Download my free Clarity Guide and take the first step toward finding your direction.</p>
        <button class="click" value="free.php"><i class="fa-solid fa-chalkboard-user"></i><b> Get the Free Guide</b></button>
    </section>
  </main>

  <?php 
    include('footer.html');
  ?>
  <script src="./assets/js/main.js"></script>
</body>
</html>

