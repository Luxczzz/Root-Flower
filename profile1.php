<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="Hassan profile for website" />
  <meta name="keywords" content="Root flower, Flowers, Hand Bouquets, flower shop" />
  <meta name="author" content="Hassan Ali Shah SYED" />
  <title>Hassan Profile | Root Flower </title>

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=ADLaM+Display&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Style -->
  <link rel="stylesheet" href="styles/style.css" />
  <link rel="icon" type="image/png" href="images/logo-title.jpeg">
</head>
<body>

<?php include("header.php"); ?>

<div id="hassan-card-wrapper">
  <input type="checkbox" id="hassan-flip-toggle" />

  <div id="hassan-card">
    <!-- FRONT -->
    <div id="hassan-card-front">
      <div id="hassan-banner"></div>

      <div id="hassan-content">
        <div id="hassan-image-box">
          <img src="images/profile1.jpg" alt="Profile Picture" id="hassan-image">
        </div>

        <h2 id="hassan-name">Hassan Ali Shah SYED</h2>
        <p id="hassan-role">Bachelor Of Computer Science</p>

        <p id="hassan-bio">
         Student ID: 105797705
        </p>

<div id="hassan-buttons">
  <a href="mailto:105797705@students.swinburne.edu.my" id="hassan-email-btn" class="fancy-btn-profile">📧 Email Me</a>
  <label for="hassan-flip-toggle" id="hassan-more-btn" class="fancy-btn-profile">🔍 More Details</label>
</div>
</div>
</div>

<!-- BACK -->
<div id="hassan-card-back">
  <h2 id="hassan-back-heading">About Me</h2>
  <p id="hassan-back-text">
    I really enjoy coding because it lets me solve problems and create new things from scratch.
    I like experimenting with different types of programs and learning how they work behind the scenes. 
    Outside of coding, I love playing games and listening to music — they help me relax and often give me new ideas.
    For me, coding is both a challenge and something I truly enjoy doing every day.
  </p>
  <label for="hassan-flip-toggle" id="hassan-back-btn" class="fancy-btn-profile">⬅ Back</label>
</div>
  </div>

  <!-- SLIDE-OUT TABLE BELOW -->
  <div id="hassan-slide-table">
    <table>
      <tr><th>City Of Origin</th><td>Karachi, Pakistan</td></tr>
      <tr><th>Date Of Birth</th><td>22 December 2006</td></tr>
      <tr><th>Favourite Movie</th><td>Spider-man into the spider-verse</td></tr>
      <tr><th>Favourite Music</th><td>Rock</td></tr>
    </table>
  </div>
</div>
<?php include("footer.php"); ?>
</body>
</html>