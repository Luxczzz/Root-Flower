<!DOCTYPE html> 
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Workshop Registration Page | Root Flower</title>

<!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=ADLaM+Display&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Style -->
  <link rel="stylesheet" href="styles/style.css" />
  <link rel="icon" type="image/png" href="images/logo-title.jpeg">
</head>
<body>

<?php include("header.php"); ?>

  <!-- ===== FORM ===== -->
  <main class = "form-everything">
    <div class="form-box">
      <h2><i class="fa-solid fa-seedling"></i> Register for Our Workshop</h2>
      <p class="subtitle">✨ Fill Out The Form Below To Secure Your Spot In Our Exciting And Creative Workshops ✨</p>

      <form action="mailto:105797705@students.swinburne.edu.my,104407320@students.swinburne.edu.my,105799413@students.swinburne.edu.my" method="post">
        
        <label for="fname">First Name:</label>
        <input type="text" id="fname" name="First Name" maxlength="25" pattern="[A-Za-z]+" required>

        <label for="lname">Last Name:</label>
        <input type="text" id="lname" name="Last Name" maxlength="25" pattern="[A-Za-z]+" required>

        <label for="email">Email Address:</label>
        <input type="email" id="email" name="Email" required>

        <label for="phone">Phone Number:</label>
        <input type="tel" id="phone" name="Phone" maxlength="10" pattern="[0-9]{10}" placeholder="Enter 10-digit number" required>

        <fieldset>
          <legend>Workshop Preferences</legend>

          <label for="workshop-type">Select Workshop:</label>
          <select id="workshop-type" name="Workshop Type" required>
            <option value="">-- Choose a Workshop --</option>
            <option value="Flower Arrangement">Flower Arrangement</option>
            <option value="Bouquet Design">Bouquet Design</option>
            <option value="Seasonal Decoration">Seasonal Decoration</option>
            <option value="Wedding Special">Wedding Special</option>
          </select>

          <p class="fieldset-title">Preferred Session:</p>
          <div class="radio-group">
  <label><input type="radio" name="Preferred Session" value="Morning" required> Morning (9AM - 12PM)</label>
  <label><input type="radio" name="Preferred Session" value="Afternoon"> Afternoon (1PM - 4PM)</label>
  <label><input type="radio" name="Preferred Session" value="Evening"> Evening (5PM - 8PM)</label>
</div>

          <p class="fieldset-title">Additional Options:</p>
          <div class="checkbox-group">
            <label><input type="checkbox" name="Extras" value="Include Materials"> Include Materials</label>
            <label><input type="checkbox" name="Extras" value="Receive Certificate"> Receive Certificate</label>
            <label><input type="checkbox" name="Extras" value="Include Refreshments"> Include Refreshments</label>
            <label><input type="checkbox" name="Extras" value="Special Gift Pack"> Special Gift Pack</label>
          </div>
        </fieldset>

        <label for="date">Preferred Start Date:</label>
        <input type="date" id="date" name="Preferred Date" required>

        <label for="participants">Number of Participants:</label>
        <input type="number" id="participants" name="Participants" min="1" max="50" required>

        <label for="comments">Additional Comments:</label>
        <textarea id="comments" name="Comments" rows="5" cols="30"></textarea>

        <button type="submit" class="submit-btn"><i class="fa-solid fa-paper-plane"></i> Submit Registration</button>
        <button type="reset" class="reset-btn"><i class="fa-solid fa-rotate"></i> Reset Form</button>
      </form>
    </div>
  </main>

<?php include("footer.php"); ?>
</body>
</html>
