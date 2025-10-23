  <?php
    echo
  '<!-- ====== HEADER ====== -->
  <header class="site-header">
    <!-- Left: Logo + Brand -->
    <div class="branding">
      <a href="index.php" class="home-link">
        <img class="logo" src="images/logo.png" alt="Root Flower logo" />
        <span class="brand-name">Root Flower</span>
      </a>
    </div>

    
    <nav aria-label="Main navigation">
      <ul class="menu">
        <li><a href="index.php" class = "active">Home</a></li>

        <li class="has-sub">
          <a href="product1.php"><i class="fa-solid fa-heart"></i> Products <i class="fa-solid fa-chevron-down"></i></a>
          <ul class="submenu">
            <li><a href="product1.php">Hand Bouquet</a></li>
            <li><a href="product2.php">CNY Decoration</a></li>
            <li><a href="product3.php">Grand Opening</a></li>
            <li><a href="product4.php">Graduation</a></li>
          </ul>
        </li>

        <li class="has-sub">
          <a href="activity1.php"><i class="fa-solid fa-heart"></i> Activities <i class="fa-solid fa-chevron-down"></i></a>
          <ul class="submenu">
            <li><a href="activity1.php">Workshop</a></li>
            <li><a href="activity2.php">Promotion</a></li>
          </ul>
        </li>

        <li><a href="register.php">Workshop Registration</a></li>
        <li><a href="enquiry.php">Enquiry</a></li>
        <li><a href="membership.php">Membership</a></li>
        <li><a href="about.php">About Us</a></li>
      </ul>
    </nav>

    <div class="header-icons">
      <a class="icon user" href="login.php" aria-label="Login">
        <i class="fa-solid fa-user"></i>
      </a>
    </div>
  </header>
  <!-- ====== END HEADER ====== -->';
?>