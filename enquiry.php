<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Enquiry Form | Root Flower</title>

<!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=ADLaM+Display&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Style -->
  <link rel="stylesheet" href="styles/style.css" />
  <link rel="icon" type="image/png" href="images/logo-title.jpeg">
</head>
<body>

 <?php include("header.php"); ?>


  <main class = "form-everything">
    <div class="form-box">
      <h2>Make an Enquiry</h2>
      <p class="tagline">
        We’re Here To Help You With Your Questions.<br>
        Fill Out The Form Below And Our Team Member Will Get Back To You Promptly.
      </p>

      <form action="mailto:105797705@students.swinburne.edu.my,104407320@students.swinburne.edu.my,105799413@students.swinburne.edu.my" method="post">
        <fieldset>
          <legend>Personal Information</legend>

          <label for="fname">First Name:</label>
          <input type="text" id="fname" name="First Name" maxlength="25" pattern="[A-Za-z]+" required>

          <label for="lname">Last Name:</label>
          <input type="text" id="lname" name="Last Name" maxlength="25" pattern="[A-Za-z]+" required>

          <label for="email">Email Address:</label>
          <input type="email" id="email" name="Email" required>

          <label for="phone">Phone Number:</label>
          <input type="tel" id="phone" name="Phone" maxlength="10" pattern="\d{10}" placeholder="e.g. 0123456789" required>

          <label for="dob">Date Of Birth:</label>
          <input type="date" id="dob" name="Date of Birth" required>
        </fieldset>

        <fieldset>
          <legend>Enquiry Details</legend>

          <label for="enquiry">Enquiry Type:</label>
          <select id="enquiry" name="Enquiry Type" required>
            <option value="">-- Select --</option>
            <option value="Products">Products</option>
            <option value="Membership">Membership</option>
            <option value="Workshop">Workshop</option>
          </select>

          <label>Preferred Mode Of Communication:</label>
          <div class="checkbox-group">
            <label><input type="checkbox" name="Communication" value="Email"> Email</label>
            <label><input type="checkbox" name="Communication" value="Phone"> Phone</label>
            <label><input type="checkbox" name="Communication" value="WhatsApp"> WhatsApp</label>
          </div>

          <label>Would You Like To Subscribe To Our Newsletter?</label>
          <div class="radio-group">
            <label><input type="radio" name="Newsletter" value="Yes" required> Yes</label>
            <label><input type="radio" name="Newsletter" value="No"> No</label>
          </div>

          <label for="comments">Comments:</label>
          <textarea id="comments" name="Comments" rows="5" required></textarea>
        </fieldset>

        <button type="submit" class="submit-btn">Send Enquiry</button>
        <button type="reset" class="reset-btn">Reset Form</button>
      </form>
    </div>
  </main>

<?php include("footer.php"); ?>

</body>
</html>
