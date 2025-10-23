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

  <!-- ===== PROFILE BODY ===== -->
  <section class="profile-container">
    <div class="flip-card">
      <div class="flip-card-inner">
        <div class="flip-card-front">
          <img src="images/profile3.jpg" alt="Ali Murtaza Shah SYED Profile Picture">

          <h1>Name : Ali Murtaza Shah SYED</h1>
          <h2>Student ID : 104407320</h2>
          <h3>Program : Bachelor Of Computer Science</h3>

          <table>
            <tr>
              <th>City Of Origin</th>
              <td>Karachi, Pakistan</td>
            </tr>
            <tr>
              <th>Date Of Birth</th>
              <td>21 December 2005</td>
            </tr>
            <tr>
              <th>Leisure Activity</th>
              <td>Exploring Cinema</td>
            </tr>
            <tr>
              <th>Favourite Movie</th>
              <td>The Shawshank Redemption (1994)</td>
            </tr>
          </table>
        </div>

        <div class="flip-card-back">
          <h2>About Me</h2>
          <p>I’m A Passionate Computer Science Student Who Loves Exploring Cinema And Technology. Always Eager To Learn, Innovate, And Create Meaningful Digital Experiences That Connect Creativity With Code.</p>

          <!-- ✉️ Email Me Button -->
          <a href="mailto:104407320@students.swinburne.edu.my" class="email-btn">
            <i class="fa-solid fa-envelope"></i> Email Me
          </a>
        </div>
      </div>
    </div>
  </section>
<?php include("footer.php"); ?>
</body>
</html>
