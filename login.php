<!DOCTYPE html> 
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Page | Root Flower</title>

<!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=ADLaM+Display&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Style -->
  <link rel="stylesheet" href="styles/style.css" />
  <link rel="icon" type="image/png" href="images/logo-title.jpeg">
</head>
<body>

<?php include("header.php"); ?>


   <!-- ===== LOGIN FORM ===== -->
  <div class="container">
    <div class="login-box">
      <h2>Access Your Account</h2>
      <p>Welcome back! Sign In To Manage Your Profile, Check Your Memberships, And Explore Exclusive Content.</p>

      <form onsubmit="event.preventDefault(); alert('This Is A Dummy Login Form.');">

        <label for="login">Username :</label>
        <input type="text" id="login" name="login" maxlength="10" pattern="[A-Za-z]+" placeholder="Enter Username" required>

        <label for="password">Password :</label>
        <input type="password" id="password" name="password" maxlength="25" pattern="[A-Za-z]+" placeholder="Enter Password" required>

        <button type="submit" class="submit-btn">Login</button>

        <!-- Forgot password link (non-functional) -->
        <p class="forgot-password">
          <a href="#" onclick="return false;">Forgot Password?</a>
        </p>
      </form>
    </div>
  </div>

<?php include("footer.php"); ?>

</body>
</html>
