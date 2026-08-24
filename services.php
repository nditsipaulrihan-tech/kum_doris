
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="./assets/img/icon.png" type="image/x-icon">
  <link rel="stylesheet" href="./assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <style>
    @import url(./assets/css/services.css);
  </style>
  <title>Services</title>
</head>  
<body>
<?php 
  include('header.html');
?>
  
  <main>
    <h2>Work with Doris</h2>
    <p>Real help. Real clarity. Real results.</p>
    <div class="my-s">
      <div>
        <img src="./assets/img/r1.jpg"><br>
        <h3>RESEARCH ASSISTANCE AND DATA ANALYSIS</h3>
        <p>Final year students at Degree, Masters and PhD level who are struggling with their research projects whether at the beginning, the middle, or the defense stage.</p>
        <h4>What I help with:</h4>
        <ul>
          <li>Research methodology guidance</li>
          <li>Data cleaning and analysis</li>
          <li>Dissertation chapter review</li>
          <li>PowerPoint preparation for defense</li>
          <li>One on one research consultation sessions</li>
          <li>What you will walk away with:</li>
          <li>Clarity about your research. Confidence in your methodology. Work you are proud to defend.</li>
        </ul>
        <button class="cont-btn" data-subject="Research Assistant"><i class="fa-regular fa-calendar"></i><b> Book a Session</b></button>
      </div>
      <div>
        <img src="./assets/img/cl.jpg"><br>
        <h3>CLARITY COACHING</h3>
        <p>Ambitious professionals and entrepreneurs who are feeling scattered, stuck, or unclear about their next move. People who are working hard but going nowhere and need direction not more motivation.</p>
        <h4>What we work on:</h4>
        <ul>
          <li>Identifying your values, purpose and direction</li>
          <li>Cutting through confusion to find your next meaningful step</li>
          <li>Building focus and intentionality into your daily life and work</li>
          <li>What you will walk away with:</li>
          <li>Clarity. Direction. Confidence to move.</li>
        </ul>
        <button  class="cont-btn" data-subject="Clarity Coach"><i class="fa-regular fa-calendar"></i><b> Book a Session</b></button>
      </div>
      <div>
        <img src="./assets/img/s2.jpg"><br>
        <h3>SPEAKING AND WORKSHOPS</h3>
        <p><b>Available for:</b> Schools and universities, corporate events, church conferences, community gatherings, online webinars</p>
        <h4>Topics I speak on:</h4>
        <ul>
          <li>Clarity Before Hustle: How to find real direction in a world full of noise, distractions, and endless options.</li>
          <li>Making Money Online in Africa: What actually works, what is pure hype, and how to build digital income from where you are. </li>
          <li>Research methodology in the age of AI</li>
          <li>Building a personal brand that pays</li>
          <li>The power of knowing your worth and pricing it</li>
        </ul>
        <button  class="cont-btn" data-subject="Speaking Enquiry"><i class="fa-solid fa-microphone"></i><b> Invite Me to Speak</b></button>
      </div>
    </div>
    <div class="g-e">
      <h3>GENERAL ENQUIRIES</h3>
    <p>For any service not listed here — reach out directly.</p>
    <button  class="cont-btn" data-subject="Other Services"><i class="fa-solid fa-envelope"></i><b> Contact Doris</b></button>
    </div>

    <section class="gallery">
      <div class="slider">
      <div class="item">
        <img src="./assets/img/se.jpeg">
      </div>
      <div class="item">
        <img src="./assets/img/se2.jpeg">
      </div>
      <div class="item">
        <img src="./assets/img/se3.jpeg">
      </div>
    </div>
    </section>
  </main>

  <?php 
    include('footer.html');
  ?>
  <script src="./assets/js/main.js"></script>
</body>
</html>
