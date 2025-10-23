<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="Grand Opening product page for website" />
  <meta name="keywords" content="Root flower, Flowers, Hand Bouquets, flower shop" />
  <meta name="author" content="Hassan Ali Shah SYED" />
  <title>Grand Opening Collection | Root Flower </title>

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
  <section class="hero-section-pro">
    <div class="hero-bg-pro">
      <img src="images/open-hero.jpg" alt="Grand Opening background">
    </div>

    <div class="hero-text-pro">
      <h1>Celebrate Grand Openings with Style</h1>
      <p>Vibrant floral stands to mark success and new beginnings.<br>
         Designed to impress, inspire, and bring prosperity.<br>
         Perfect for shops, offices, and celebrations.</p>
      <a class="fancy-btn-open" href="#product-list">View All</a>
    </div>

    <div class="featured-card">
      <input id="flip-1" class="flip-toggle" type="checkbox" />
      <div class="card-inner">
        <div class="flip-face flip-front">
          <div class="card-top">
            <img src="images/open1.jpg" alt="Featured bouquet">
            <div class="bestseller-badge">
              <div class="star"><i class="fa-solid fa-star"></i></div>
              <div class="text">Bestseller</div>
            </div>
          </div>
          <div class="card-bottom">
            <label for="flip-1" class="flip-label">Details</label>
          </div>
        </div>

        <div class="flip-face flip-back">
          <h3>#1 Best Seller Stand</h3>
          <p>Our No.1 grand opening flower stand — bold colors and lush blooms that convey good luck and success.</p>
          <br>
          <div class="back-buttons">
            <a class="go-product" href="#featured-product">Go to Product</a>
            <label for="flip-1" class="back-close">Back</label>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ====== END MAIN CONTENT ====== -->


  <!-- ====== PRODUCT LIST SECTION ====== -->
  <section id="product-list">
    <div class="product-header">
      <h2>All Grand Opening Bouquets</h2>
    </div>

    <div class="product-filters">
      <input type="radio" name="filter" id="filter-all" checked>
      <label class="filter-btn" for="filter-all">All</label>

      <input type="radio" name="filter" id="filter-bestseller">
      <label class="filter-btn" for="filter-bestseller">Bestseller</label>

      <input type="radio" name="filter" id="filter-new">
      <label class="filter-btn" for="filter-new">New</label>

      <input type="radio" name="filter" id="filter-old">
      <label class="filter-btn" for="filter-old">Old</label>

      <div class="product-grid">

        <!-- Product 1 -->
        <div class="product-card bestseller new" id="featured-product">
          <div class="bestseller-badge">
            <div class="star"><i class="fa-solid fa-star"></i></div>
            <div class="text">Bestseller</div>
          </div>
          <figure>
            <img src="images/open1.jpg" alt="product1 photo">
            <h3>Amber Glow</h3>
            <figcaption>Bright orange blooms symbolizing creativity, joy, and success.</figcaption>
          </figure>
          <div class="product-info">
            <a href="enquiry.html" class="cart-btn">Refer to Inquiry Form for Price</a>
          </div>
        </div>

        <!-- Product 2 -->
        <div class="product-card bestseller new">
          <div class="bestseller-badge">
            <div class="star"><i class="fa-solid fa-star"></i></div>
            <div class="text">Bestseller</div>
          </div>
          <figure>
            <img src="images/open2.jpg" alt="product2 photo">
            <h3>Fiery Dawn</h3>
            <figcaption>Bold red and orange blossoms celebrating passion and energy.</figcaption>
          </figure>
          <div class="product-info">
            <a href="enquiry.html" class="cart-btn">Refer to Inquiry Form for Price</a>
          </div>
        </div>

        <!-- Product 3 -->
        <div class="product-card new">
          <figure>
            <img src="images/open3.jpg" alt="product3 photo">
            <h3>Golden Horizon</h3>
            <figcaption>Radiant gold flowers representing wealth, strength, and opportunity.</figcaption>
          </figure>
          <div class="product-info">
            <a href="enquiry.html" class="cart-btn">Refer to Inquiry Form for Price</a>
          </div>
        </div>

        <!-- Product 4 -->
        <div class="product-card new">
          <figure>
            <img src="images/open4.jpg" alt="product4 photo">
            <h3>Crimson Celebration</h3>
            <figcaption>Rich red blooms symbolizing prosperity, pride, and new beginnings.</figcaption>
          </figure>
          <div class="product-info">
            <a href="enquiry.html" class="cart-btn">Refer to Inquiry Form for Price</a>
          </div>
        </div>

        <!-- Product 5 -->
        <div class="product-card old">
          <figure>
            <img src="images/open5.jpg" alt="product5 photo">
            <h3>Sunset Charm</h3>
            <figcaption>Soft orange petals shining with warmth, happiness, and confidence.</figcaption>
          </figure>
          <div class="product-info">
            <a href="enquiry.html" class="cart-btn">Refer to Inquiry Form for Price</a>
          </div>
        </div>

        <!-- Product 6 -->
        <div class="product-card old">
          <figure>
            <img src="images/open6.jpg" alt="product6 photo">
            <h3>Regal Harmony</h3>
            <figcaption>Elegant gold and grey blooms evoking balance, dignity, and achievement.</figcaption>
          </figure>
          <div class="product-info">
            <a href="enquiry.html" class="cart-btn">Refer to Inquiry Form for Price</a>
          </div>
        </div>

        <!-- Product 7 -->
        <div class="product-card old">
          <figure>
            <img src="images/open7.jpg" alt="product7 photo">
            <h3>Royal Bloom</h3>
            <figcaption>Purple and pink blossoms celebrating grace, beauty, and confidence.</figcaption>
          </figure>
          <div class="product-info">
            <a href="enquiry.html" class="cart-btn">Refer to Inquiry Form for Price</a>
          </div>
        </div>

        <!-- Product 8 -->
        <div class="product-card new">
          <figure>
            <img src="images/open8.jpg" alt="product8 photo">
            <h3>Blushing Roses</h3>
            <figcaption>Classic rose bouquet expressing admiration, charm, and heartfelt appreciation.</figcaption>
          </figure>
          <div class="product-info">
            <a href="enquiry.html" class="cart-btn">Refer to Inquiry Form for Price</a>
          </div>
        </div>

        <!-- Product 9 -->
        <div class="product-card old">
          <figure>
            <img src="images/open9.jpg" alt="product9 photo">
            <h3>Sky Serenade</h3>
            <figcaption>Sky blue and pink blooms symbolizing hope, dreams, and peace.</figcaption>
          </figure>
          <div class="product-info">
            <a href="enquiry.html" class="cart-btn">Refer to Inquiry Form for Price</a>
          </div>
        </div>

        <!-- Product 10 -->
        <div class="product-card old">
          <figure>
            <img src="images/open10.jpg" alt="product10 photo">
            <h3>Lavender Luxe</h3>
            <figcaption>Purple and pink flowers radiating elegance, joy, and celebration.</figcaption>
          </figure>
          <div class="product-info">
            <a href="enquiry.html" class="cart-btn">Refer to Inquiry Form for Price</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ====== ASIDE SECTION ====== -->
<aside class="membership-product-aside">
  <h2>Membership Benefits</h2>

  <table class="membership-table">
    <tr>
      <th class="membership-th">Discount</th>
      <td class="membership-td-1">15% off all bouquets</td>
    </tr>
    <tr>
      <th class="membership-th">Perks</th>
      <td class="membership-td">Free delivery on orders above RM100</td>
    </tr> 
  </table>

  <dl class="membership-dl">
    <dt class="membership-dt">Member Points:</dt>
    <dd class="membership-dd">Earn points for every purchase and redeem them later.</dd>
    <dt class="membership-dt">Exclusive Offers:</dt>
    <dd class="membership-dd">Members get early access to sales and new bouquets.</dd>
  </dl>

  <ol class="membership-list">
    <li class="membership-item"><a href="product2.html">Chinese New Year Bouquets</a></li>
    <li class="membership-item"><a href="product3.html">Grand Opening Bouquets</a></li>
    <li class="membership-item"><a href="product4.html">Graduation Bouquets</a></li>
  </ol>
</aside>

<?php include("footer.php"); ?>

  <!-- Butterfly trigger -->
  <input type="checkbox" id="ad-toggle" hidden>
  <div class="butterfly">
    <label for="ad-toggle">
      <img src="images/butterfly.gif" alt="Butterfly">
    </label>
  </div>

  <!-- Popup Ad -->
  <div class="ad-popup">
    <div class="ad-content">
      <label for="ad-toggle" class="close-btn">✖</label>
      <div class="ad-image">
        <img src="images/butterfly-ad.jpg" alt="Bouquet Ad">
        <div class="ad-text">
          <h2>Check out our membership!</h2>
          <p>Get 15% off with free delivery on orders over RM100</p>
          <a href="activity2.html" class="ad-btn">Go to Promotion</a>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
