<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="CNY Bouquet product page for website" />
  <meta name="keywords" content="Root flower, Flowers, Hand Bouquets, flower shop" />
  <meta name="author" content="Hassan Ali Shah SYED" />
  <title>CNY Bouquet Collection | Root Flower </title>

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=ADLaM+Display&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Style -->
  <link rel="stylesheet" href="styles/style.css" />
  <link rel="icon" type="image/png" href="images/logo-title.jpeg">
</head>
<body>

<?php include("header.php"); ?>

  <!-- ====== HERO SECTION ====== -->
  <section class="hero-section-pro">
    <div class="hero-bg-pro">
      <img src="images/cny-hero.jpg" alt="Chinese New Year background">
    </div>

    <div class="hero-text-pro">
      <h1>Celebrate Chinese New Year with Blooming Prosperity</h1>
      <p>Welcome the Lunar New Year with vibrant,
 handcrafted floral arrangements that symbolize luck, 
happiness, and new beginnings, adding color and joy to every celebration.</p>
      <a class="fancy-btn-cny" href="#product-list">View All</a>
    </div>

    <div class="featured-card">
      <input id="flip-2" class="flip-toggle" type="checkbox" />
      <div class="card-inner">
        <div class="flip-face flip-front">
          <div class="card-top">
            <img src="images/cny1.jpg" alt="featured Bouquet">
            <div class="bestseller-badge">
              <div class="star"><i class="fa-solid fa-star"></i></div>
              <div class="text">Bestseller</div>
            </div>
          </div>
          <div class="card-bottom">
            <label for="flip-2" class="flip-label">Details</label>
          </div>
        </div>

        <div class="flip-face flip-back">
          <h3>Red Bloom Fortune</h3>
          <p>Our newest CNY floral release — a fresh arrangement that celebrates prosperity, happiness, and the spirit of new beginnings.</p>
        <br>    
          <div class="back-buttons">
            <a class="go-product" href="#product-list">Go to Product</a>
            <label for="flip-2" class="back-close">Back</label>
          </div>
        </div>
      </div>
    </div>
  </section>


  <!-- ====== PRODUCT LIST ====== -->
  <section id="product-list">
    <div class="product-header">
      <h2>All Chinese New Year Decorations</h2>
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
    <img src="images/cny1.jpg" alt="Product 1 photo">
    <h3>Empress Bloom Bouquet</h3>
    <figcaption>Radiant pink and gold blooms celebrating love’s prosperity.</figcaption>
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
    <img src="images/cny2.jpg" alt="Product 2 photo">
    <h3>Golden Harmony Bouquet</h3>
    <figcaption>Radiant blooms symbolizing luck, unity, and endless prosperity.</figcaption>
  </figure>
  <div class="product-info">
    <a href="enquiry.html" class="cart-btn">Refer to Inquiry Form for Price</a>
  </div>
</div>

<!-- Product 3 -->
<div class="product-card bestseller new">
  <div class="bestseller-badge">
    <div class="star"><i class="fa-solid fa-star"></i></div>
    <div class="text">Bestseller</div>
  </div>
  <figure>
    <img src="images/cny3.jpg" alt="Product 3 photo">
    <h3>Imperial Radiance Flowers</h3>
    <figcaption>Luxurious gold tones honoring strength, beauty, and fortune.</figcaption>
  </figure>
  <div class="product-info">
    <a href="enquiry.html" class="cart-btn">Refer to Inquiry Form for Price</a>
  </div>
</div>

<!-- Product 4 -->
<div class="product-card bestseller">
  <div class="bestseller-badge">
    <div class="star"><i class="fa-solid fa-star"></i></div>
    <div class="text">Bestseller</div>
  </div>
  <figure>
    <img src="images/cny4.jpg" alt="Product 4 photo">
    <h3>Crimson Fortune Blooms</h3>
    <figcaption>Vibrant reds celebrating joy, success, and new beginnings.</figcaption>
  </figure>
  <div class="product-info">
    <a href="enquiry.html" class="cart-btn">Refer to Inquiry Form for Price</a>
  </div>
</div>

<!-- Product 5 -->
<div class="product-card new">
  <figure>
    <img src="images/cny5.jpg" alt="Product 5 photo">
    <h3>Sunlit Prosperity Bouquet</h3>
    <figcaption>Warm blossoms glowing with hope, happiness, and blessings.</figcaption>
  </figure>
  <div class="product-info">
    <a href="enquiry.html" class="cart-btn">Refer to Inquiry Form for Price</a>
  </div>
</div>

<!-- Product 6 -->
<div class="product-card old">
  <figure>
    <img src="images/cny6.jpg" alt="Product 6 photo">
    <h3>Phoenix Grace Blooms</h3>
    <figcaption>Fiery hues representing rebirth, courage, and lifelong triumphs.</figcaption>
  </figure>
  <div class="product-info">
    <a href="enquiry.html" class="cart-btn">Refer to Inquiry Form for Price</a>
  </div>
</div>

<!-- Product 7 -->
<div class="product-card old">
  <figure>
    <img src="images/cny7.jpg" alt="Product 7 photo">
    <h3>Royal Dawn Arrangement</h3>
    <figcaption>Majestic reds and golds welcoming prosperity and strength.</figcaption>
  </figure>
  <div class="product-info">
    <a href="enquiry.html" class="cart-btn">Refer to Inquiry Form for Price</a>
  </div>
</div>

<!-- Product 8 -->
<div class="product-card old">
  <figure>
    <img src="images/cny8.jpg" alt="Product 8 photo">
    <h3>Eternal Bloom Bouquet</h3>
    <figcaption>Elegant blossoms embodying everlasting love, harmony, and grace.</figcaption>
  </figure>
  <div class="product-info">
    <a href="enquiry.html" class="cart-btn">Refer to Inquiry Form for Price</a>
  </div>
</div>

<!-- Product 9 -->
<div class="product-card new">
  <figure>
    <img src="images/cny9.jpg" alt="Product 9 photo">
    <h3>Lotus Blooms</h3>
    <figcaption>Sacred flowers reflecting peace, wisdom, and pure fortune.</figcaption>
  </figure>
  <div class="product-info">
    <a href="enquiry.html" class="cart-btn">Refer to Inquiry Form for Price</a>
  </div>
</div>

<!-- Product 10 -->
<div class="product-card old">
  <figure>
    <img src="images/cny10.jpg" alt="Product 10 photo">
    <h3>Blossom of Wealth</h3>
    <figcaption>Bright petals radiating abundance, joy, and timeless happiness.</figcaption>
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
