<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>About us | Root Flower</title>

<!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=ADLaM+Display&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Style -->
  <link rel="stylesheet" href="styles/style.css" />
  <link rel="icon" type="image/png" href="images/logo-title.jpeg">
</head>
<body>

<?php include("header.php"); ?>

<main>
  <section class="about-us-section">
    <h2>Group Profile Menu</h2>
    
    <div class="about-us-grid">
      <div class="about-us-card">
        <div class="about-us-card-inner">
          <div class="about-us-card-front">
            <div class="about-us-image">
              <img src="images/profile.1.webp" alt="Hassan Profile Picture">
            </div>
            <div class="about-us-text">
              <h3>Hassan Ali Shah SYED</h3>
              <p>ID: 105797705</p> 
            </div>
          </div>
          
          <div class="about-us-card-back">
            <blockquote class="about-us-quote">I love Coding</blockquote>
            <a href="profile1.html" class="fancy-btn-index">Go to Profile</a>
          </div>
        </div>
      </div>

      <div class="about-us-card">
        <div class="about-us-card-inner">
          <div class="about-us-card-front">
            <div class="about-us-image">
              <img src="images/profile.2.jpg" alt="Christian Deniro Profile Picture">
            </div>
            <div class="about-us-text">
              <h3>Christian Deniro</h3>
              <br>
              <p>ID: 105799413</p>
            </div>
          </div>
          
          <div class="about-us-card-back">
            <blockquote class="about-us-quote">I love Movies</blockquote>
            <a href="profile2.html" class="fancy-btn-index">Go to Profile</a>
          </div>
        </div>
      </div>

      <div class="about-us-card">
        <div class="about-us-card-inner">
          <div class="about-us-card-front">
            <div class="about-us-image">
              <img src="images/profile.3.webp" alt="Ali Profile Picture">
            </div>
            <div class="about-us-text">
              <h3>Ali Murtaza Shah SYED </h3>
              <p>ID: 104407320</p> 
            </div>
          </div>
          
          <div class="about-us-card-back">
            <blockquote class="about-us-quote">I love Indian Movies</blockquote>
            <a href="profile3.html" class="fancy-btn-index">Go to Profile</a>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php include("footer.php"); ?>

</body>
</html>