<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Velvet Vogue</title>
    <link rel="icon" type="image/png" href="assets/logo.png">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="index.css" />
    <script src="main.js"></script>

</head>
<body>
    <div class="promo-banner">
        <p>USE CODE: <strong>SALE40</strong> AT CHECKOUT FOR 40% OFF!</p>
        <button class="promo-close" onclick="this.parentElement.style.display='none'">
            <i class="bx bx-x"></i>
    </div>

    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="index.php">Velvet Vogue</a>
                </div>

                <nav class="nav">
                    <ul class="nav-menu">
                        <li class="nav-item">
                            <a href="newarrivals.php" class="nav-link">New Arrivals</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a href="shop.php" class="nav-link">Shop <i class="bx bx-chevron-down"></i></a>
                            <div class="dropdown-menu">
                                <div class="dropdown-content">
                                    <div class="dropdown-section">
                                        <h4>Featured</h4>
                                        <ul>
                                            <li><a href="SS25 Collection.php">SS25 Collection</a></li>
                                        </ul>
                                    </div>
                                    <div class="dropdown-section">
                                        <h4>Clothing</h4>
                                        <ul>
                                            <li><a href="shop.php">All Clothing</a></li>
                                            <li><a href="men.php">Men</a></li>
                                            <li><a href="women.php">Women</a></li>
                                            
                                        </ul>
                                    </div>
                                    <div class="dropdown-section">
                                        <h4>Accessories</h4>
                                        <ul>
                                            <li><a href="accessories.php">All Accessories</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a href="offers.php" class="nav-link">Offers</a>
                        </li>
                        <li class="nav-item">
                            <a href="about.php" class="nav-link">About</a>
                        </li>
                    </ul>
                </nav>

                <div class="header-actions">
                    <button class="search-btn">
                        <i class='bx bx-search'></i>
                    </button>
                    <a href="wishlist.php" class="wishlist-btn">
                        <i class='bx bxs-heart'></i>
                        <span class="wishlist-count">0</span>
                    </a>
                    <a href="Login page/login.html" class="account-btn">
                        <i class="bx bx-user"></i>
                    </a>
                    <a href="cart.php" class="cart-btn">
                        <i class="bx bx-cart"></i>
                        <span class="cart-count">0</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <section class="hero">
        <div class="hero-slide active">
            <div class="hero-image">
                <video autoplay muted loop id="bg-video">
                    <source src="assets/intro.mp4" type="video/mp4" />
                </video>
            </div>
            <div class="hero-content">
                <div class="hero-text">
                    <span class="hero-subtitle">Latest Collection</span>
                    <h1 class="hero-title">Spring<br>Summer <em>'25</em></h1>
                    <a href="SS25 Collection.php" class="hero-btn">Discover now</a>
                </div>
            </div>
        </div>
    </section>

    <section class="responsibility-section">
        <div class="container">
            <div class="responsibility-content">
                <span class="responsibility-subtitle">Our Responsibility Program</span>
                <h2 class="responsibility-title">Let's Act!</h2>
                <a href="about.html" class="responsibility-btn">Read more</a>
            </div>
        </div>
    </section>

    <!-- Collection Banners -->
    <section class="collection-banners">
        <div class="container">
            <div class="banner-grid">
                <div class="collection-banner">
                    <div class="banner-image">
                        <img src="assets/coll1.png" alt="coll1">
                    </div>
                    <div class="banner-content">
                        <span class="banner-subtitle">NEW ACCESSORY STYLES</span>
                        <h3 class="banner-title">Our exclusive men's <em>accessories</em></h3>
                        <a href="accessories.php" class="banner-btn">Discover now</a>
                    </div>
                </div>

                <div class="collection-banner">
                    <div class="banner-image">
                        <img src="assets/coll2.png" alt="coll2">
                    </div>
                    <div class="banner-content">
                        <span class="banner-subtitle">New Collection</span>
                        <h3 class="banner-title"><em>Fresh</em> SS <em>25 releases</em></h3>
                        <a href="SS25 Collection.php" class="banner-btn">Discover now</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Brand Statement -->
    <section class="brand-statement">
        <div class="container">
            <div class="statement-content">
                <h2 class="statement-title"><em>LUXURIOUS, CONTEMPORARY APPEAL FOR</em> EVERYONE </h2>
                <a href="shop.php" class="statement-btn">Discover now</a>
            </div>
        </div>
    </section>

    <!-- Banner 02-->
    <section class="lookbook-banner">
        <div class="banner-image">
            <img src="assets/b2.png" alt="b2.png">
        </div>
        <div class="banner-content">
            <span class="banner-subtitle">Spring Summer 25</span>
            <h3 class="banner-title">Explore the <em>latest</em> Formal</h3>
            <a href="about.html" class="banner-btn">Discover now</a>
        </div>
    </section>

        <!-- Summer Collection -->
    <section class="summer-collection">
        <div class="container">
            <div class="collection-header">
                <span class="collection-subtitle">Just In</span>
                <h2 class="collection-title">Collection</h2>
            </div>
            
            <div class="products-grid">
                <div class="product-card">
                    <div class="product-image">
                        <img src="assets/w1.png" alt="Arizona Denim Jacket">
                        <div class="product-overlay">
                            <button class="wishlist-btn"><i class="bx bxs-heart"></i></button>
                            <button class="quickview-btn">View</button>
                        </div>
                    </div>
                    <div class="product-info">
                        <h3 class="product-name">Arizona denim jacket</h3>
                        <p class="product-price">79,95 EUR</p>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <img src="assets/w2.png" alt="Erlissa Jacket">
                        <div class="product-overlay">
                            <button class="wishlist-btn"><i class="bx bxs-heart"></i></button>
                            <button class="quickview-btn">View</button>
                        </div>
                    </div>
                    <div class="product-info">
                        <h3 class="product-name">Erlissa jacket</h3>
                        <p class="product-price">129,95 EUR</p>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <img src="assets/m2.png" alt="Nula Trenchcoat">
                        <div class="product-overlay">
                            <button class="wishlist-btn"><i class="bx bxs-heart"></i></button>
                            <button class="quickview-btn">View</button>
                        </div>
                        <div class="product-badge">New</div>
                    </div>
                    <div class="product-info">
                        <h3 class="product-name">Nula trenchcoat</h3>
                        <p class="product-price">129,95 EUR</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Component -->
    <footer class="footer">
        <div class="footer-container">
            <!-- Main Footer Content -->
            <div class="footer-content">
                <!-- Brand Section -->
                <div class="footer-brand">
                    <div class="brand-logo">
                        <h3 class="brand-name">Velvet Vogue</h3>
                    </div>
                    <p class="brand-description">
                        LUXURIOUS, CONTEMPORARY APPEAL FOR
                    </p>
                    <!-- Social Media Icons -->
                    <div class="social-icons">
                        <a href="https://www.facebook.com/" class="social-icon" aria-label="Facebook">
                            <i class="bx bxl-facebook"></i>
                        </a>
                        <a href="https://x.com/" class="social-icon" aria-label="Twitter">
                            <i class="bx bxl-twitter"></i>
                        </a>
                        <a href="https://www.instagram.com/" class="social-icon" aria-label="Instagram">
                            <i class="bx bxl-instagram"></i>
                        </a>
                        <a href="https://mail.google.com/" class="social-icon" aria-label="Email">
                            <i class="bx bx-envelope"></i>
                        </a>
                    </div>
                </div>

                <!-- Navigation Sections -->
                <div class="footer-nav">
                    <!-- Company Section -->
                    <div class="nav-column">
                        <h4 class="nav-title">Company</h4>
                        <ul class="nav-links">
                            <li><a href="about.html">About Us</a></li>
                            <li><a href="#">Services</a></li>
                            <li><a href="#">Community</a></li>
                            <li><a href="#">Testimonial</a></li>
                        </ul>
                    </div>

                    <!-- Support Section -->
                    <div class="nav-column">
                        <h4 class="nav-title">Support</h4>
                        <ul class="nav-links">
                            <li><a href="#">Help Center</a></li>
                            <li><a href="https://x.com/">Tweet @ Us</a></li>
                            <li><a href="#">Feedback</a></li>
                        </ul>
                    </div>

                    <!-- Contact Us Section -->
                    <div class="nav-column">
                        <h4 class="nav-title">Contact Us</h4>
                        <ul class="nav-links contact-info">
                            <li class="contact-item">
                                <i class="bx bx-phone"></i>
                                <a href="+94760084447">(+94) 76 008 4447</a>
                            </li>
                            <li class="contact-item">
                                <i class="bx bx-envelope"></i>
                                <a href="mailto:velvetvogue@gmail.com">velvetvogue@mail.com</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <div class="footer-bottom-content">
                    <p class="copyright">
                        © Copyright by CodeUtil. All rights reserved.
                    </p>
                    <div class="legal-links">
                        <a href="#">Privacy Policy</a>
                        <a href="#">Terms of Use</a>
                        <a href="#">Legal</a>
                        <a href="#">Site Map</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>