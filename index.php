<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KITTY CORNER</title>
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/iabout.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/iproducts.css">
    <link rel="stylesheet" href="css/btt.css">
    <link rel="stylesheet" href="css/slide.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"> <!-- For Social Media Icons -->
</head>

<body>
    <!-- Header Section -->
    <header>
        <h1>Welcome to KITTY CORNER</h1>
        <nav>
              <a href="index.php">Home</a> | <a href="about.php">About Us</a> | 
            <a href="products.php">Shop</a> | <a href="#footer">Contact</a> | <a href="login.html">Login</a>
        </nav>
    </header>

    <!-- Banner Section with Text -->
    <section class="banner">
                <img src="images/banner.jpg" alt="Banner" class="banner-img">
    </section>

	

  <!-- Slideshow Container -->
    <div class="slideshow-container">
        <!-- Slides -->
        <div class="slide fade">
            <img src="images/slide1.jpg" alt="Image 1">
        </div>
        <div class="slide fade">
            <img src="images/slide2.jpg" alt="Image 2">
        </div>
        <div class="slide fade">
            <img src="images/slide3.jpg" alt="Image 3">
        </div>
        <div class="slide fade">
            <img src="images/slide4.jpg" alt="Image 4">
        </div>
        <div class="slide fade">
            <img src="images/slide5.jpg" alt="Image 5">
        </div>
    </div> 
	 <script src="slide.js"></script> 
  

 <!--About section-->
        <section id="about">
          <div class="absection">
            <div class="abcontainer">
              <div class="abcontent-section">
                <div class="abtitle">
                  <h1><span>SHOP</span> <span style="color:  darkorange;">NOW</span></h1>
                </div>
                <div class="abcontent">
                <h3>Welcome to Kitty Corner, we understand that finding the perfect cat is an exciting journey. Our platform offers a curated selection of high-quality cats, each with unique personalities and traits to match your lifestyle. Whether you’re looking for a playful kitten or a calm companion, we have the ideal feline friend ready for you. Every cat in our collection has been carefully chosen for its health, temperament, and suitability to your home environment.
</br>
At Kitty Corner, we’re dedicated to helping you bring home a loving and joyful cat that will become a cherished member of your family.</h3>
</div>
</div>
</div>
<!-- Product List Section -->
    <section id="product-list">
        <div class="container">
            <h2>EXPLORE</h2>
            <div class="product-grid">
                                <!-- Product 4 -->
                <div class="product-card">
                    <img src="images/assets/explore.jpg" alt="Cat">
                    <h3>Cat</h3>
                    <p>Explore your kitty friend.</p>
                    <button class="buy-btn" onclick="window.location.href='login.html';">GO</button>
                </div>
            </div>
        </div>
    </section>

</section>

     <!-- Footer Section -->
<div class="rooter" id="footer">
    <div class="list">
        <h2>SERVICES</h2>
        <ul>
            <li><a href="#">Store Locator</a></li>
            <li><a href="#">Enter My Power</a></li>
            <li><a href="#">Buying Guide</a></li>
            <li><a href="#">Frame Size</a></li>
        </ul>
    </div>

    <div class="list">
        <h2>ABOUT US</h2>
        <ul>
            <li><a href="#">We are hiring</a></li>
            <li><a href="#">Refer & Earn</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="#">Coupons</a></li>
        </ul>
    </div>

    <div class="list">
        <h2>FOLLOW US</h2>
        <div class="social-icons">
            <img src="images/assets/square-twitter-brands-solid.svg" height="50" width="50" alt="Twitter">
            <img src="images/assets/instagram-brands-solid.svg" height="50" width="50" alt="Instagram">
            <img src="images/assets/youtube-brands-solid.svg" height="50" width="50" alt="YouTube">
            <img src="images/assets/facebook-brands-solid.svg" height="50" width="50" alt="Facebook">
        </div>
    </div>

    <!-- New Contact Info Section -->
    <div class="list">
        <h2>CONTACT US</h2>
        <ul>
            <li><strong>Email:</strong> <a href="kittycorner@gmail.com">kittycorner@gmail.com</a></li>
            <li><strong>Phone:</strong> <a href="tel:+918592827836">+91 85928 27836</a></li>
        </ul>
    </div>

    <div class="list">
        <h2>DOWNLOAD OUR APP</h2>
        <div class="app-icons">
            <a href="https://play.google.com/store/apps/details?id=en_US&pli=1" target="_blank">
                <img src="images/assets/download (1).png" alt="App Store 1">
            </a>
        </div>
    </div>

	<!-- Back to Top Button -->
    <div class="back-to-top">
        <a href="#top" class="back-to-top-btn" title="Back to Top">
            <img src="images/assets/uai.jpg" alt="Back to Top">
        </a>
    </div>

</div>

   

<script>
    window.addEventListener("scroll", function() {
        const backToTopBtn = document.querySelector('.back-to-top-btn');
        if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
            // Show the button when scrolling down more than 100px
            backToTopBtn.style.opacity = '1';
            backToTopBtn.style.pointerEvents = 'auto';
        } else {
            // Hide the button when at the top of the page
            backToTopBtn.style.opacity = '0';
            backToTopBtn.style.pointerEvents = 'none';
        }
    });
</script>




</body>
</html>
