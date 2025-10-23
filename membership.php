<!DOCTYPE html> 
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Membership Form | Root Flower</title>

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
      <h2>Join Our Membership Program</h2>
      <p class="subtitle">Unlock Exclusive Benefits, Events, And Offers By Becoming A Valued Member Of Our Community.</p>

      <form action="mailto:105797705@students.swinburne.edu.my,104407320@students.swinburne.edu.my,105799413@students.swinburne.edu.my" method="post">
        
        <label for="fname">First Name:</label>
        <input type="text" id="fname" name="First Name" maxlength="25" pattern="[A-Za-z]+" required>

        <label for="lname">Last Name:</label>
        <input type="text" id="lname" name="Last Name" maxlength="25" pattern="[A-Za-z]+" required>

        <label for="email">Email Address:</label>
        <input type="email" id="email" name="Email" required>

        <fieldset>
          <legend>Address Details</legend>

          <label for="street">Street Address:</label>
          <input type="text" id="street" name="Street Address" maxlength="40" required>

          <label for="city">City/Town:</label>
          <input type="text" id="city" name="City" maxlength="20" required>

          <label for="state">State:</label>
          <select id="state" name="State" required>
            <option value="">-- Select State --</option>
            <option value="Johor">Johor</option>
            <option value="Penang">Penang</option>
            <option value="Sabah">Sabah</option>
            <option value="Sarawak">Sarawak</option>
            <option value="Selangor">Selangor</option>
            <option value="Kuala Lumpur">Kuala Lumpur</option>
            <option value="Putrajaya">Putrajaya</option>
          </select>

          <label for="postcode">Postcode:</label>
          <input type="text" id="postcode" name="Postcode" pattern="[0-9]{5}" maxlength="5" placeholder="e.g. 93350" required>
        </fieldset>

        <label for="phone">Phone Number:</label>
        <input type="tel" id="phone" name="Phone" maxlength="10" pattern="[0-9]{10}" placeholder="Enter 10-digit number" required>

        <label for="date">Membership Start Date:</label>
        <input type="date" id="date" name="Start Date" required>

        <label for="participants">Number of Members:</label>
        <input type="text" id="participants" name="Number of Members" maxlength="2" pattern="[A-Za-z0-9]+" required>

        <label for="comments">Comments:</label>
        <textarea id="comments" name="Comments" rows="5" cols="30"></textarea>

        <button type="submit" class="submit-btn">Submit Membership</button>
        <button type="reset" class="reset-btn">Reset Form</button>
      </form>
    </div>
  </main>

<?php include("footer.php"); ?>

</body>
</html>
