<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Index | Root Flower</title>

<!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=ADLaM+Display&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Style -->
  <link rel="stylesheet" href="styles/style.css" />
  <link rel="icon" type="image/png" href="images/logo-title.jpeg">
</head>
<body>

<?php include("header.php"); ?>
	
<!-- ====== MAIN CONTENT ====== -->
<main>
  <!-- Hero Banner Section  -->
  <div class="slideshow-container">
    <!-- Static Hero Image (fills the container) -->
    <div class="hero-image">
      <img src="images/index1.jpg" alt="Welcome Image for Root Flowers" loading="lazy">
    </div>

    <!-- Overlay: Hero text + button (centered on image) -->
    <div class="slideshow-overlay">
      <h2 class="hero-text">Special Deals This Season</h2>
      <p class="hero-subtext">Celebrate love, life, and joy with Root Flowers.</p>
      <a href="product1.html" class="fancy-btn-index">Shop Now</a>
    </div>
  </div>

  <br>


<!-- Introduction to the company Section -->
<section class="welcome-section" aria-label="Introduction to Root Flowers">
  <img src="images/logo.png" alt="Welcome to Root Flowers Image" class="welcome-image">
  <div class="welcome-text">
    <h2>Welcome to Root Flowers</h2>
    <p>At Root Flowers, we love turning moments into memories with beautiful blooms. From heartfelt hand bouquets, festive CNY decorations, vibrant grand opening flowers, to joyful graduation arrangements—we’ve got the perfect flowers for every occasion.</p>
  </div>
</section>

<!-- Latest Promotions Section -->
<section class="latest-promotion">
  <h2>Latest Promotions</h2>

  <div class="promotion-grid">
    <div class="promotion-item">
      <div class="promotion-image">
        <img src="images/promotion1.png" alt="Latest Promotion Image">
      </div>
      <div class="promotion-text">
        <h3>Cry Baby and Haeci Bouquet Giveaway</h3>
      </div>
      <a href="activity2.html" class="fancy-btn-index">Go to Promotion</a>
    </div>

    <div class="promotion-item">
      <div class="promotion-image">
        <img src="images/promotion2.png" alt="Latest Promotion Image">
      </div>
      <div class="promotion-text">
        <h3>Our Flower Booth is Open! Come Visit Us Here</h3>
      </div>
      <a href="activity2.html" class="fancy-btn-index">Go to Promotion</a>
    </div>

    <div class="promotion-item">
      <div class="promotion-image">
        <img src="images/promotion3.jpeg" alt="Latest Promotion Image">
      </div>
      <div class="promotion-text">
        <h3>Christmas Workshop Class Slot Giveaway</h3>
      </div>
      <a href="activity2.html" class="fancy-btn-index">Go to Promotion</a>
    </div>
  </div>
</section>


<!-- Latest News Section -->
<section class="latest-news-section">
  <h2>Latest News</h2>

  <div class="news-grid">
    <a href="product1.html" class="news-item">
      <div class="news-image">
        <img src="images/news1.jpeg" alt="Latest News Image">
      </div>
      <div class="news-text">
        <h3>New Happy Valentines Day Bundle!</h3>
      </div>
    </a>

    <a href="product2.html" class="news-item">
      <div class="news-image">
        <img src="images/news2.jpeg" alt="Latest News Image">
      </div>
      <div class="news-text">
        <h3>New CNY (Chinese New Year) Bundle!</h3>
      </div>
    </a>

    <a href="product4.html" class="news-item">
      <div class="news-image">
        <img src="images/news3.jpeg" alt="Latest News Image">
      </div>
      <div class="news-text">
        <h3>New Happy Graduation Day Bundle!</h3>
      </div>
    </a>
  </div>
</section>
</main>

<?php include("footer.php"); ?>

</body>
</html>