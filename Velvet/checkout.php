<?php
session_start();

// Configuration
$stripe_secret_key = $_ENV['STRIPE_SECRET_KEY'] ?? '';
$site_domain = $_ENV['REPLIT_DEV_DOMAIN'] ?? $_ENV['REPLIT_DOMAINS'] ?? 'localhost:8000';

// Product catalog
$products = [
    'men_utility_shirt' => [
        'name' => "Men's Brown Utility Shirt",
        'price' => 79.95,
        'image' => 'attached_assets/m2_1757758427269.png',
        'size' => 'M',
        'color' => 'Brown'
    ],
    'women_utility_blouse' => [
        'name' => "Women's Cream Utility Blouse", 
        'price' => 129.95,
        'image' => 'attached_assets/w2_1757758430813.png',
        'size' => 'S',
        'color' => 'Cream'
    ]
];

// Calculate totals
$subtotal = 79.95 + 129.95;
$discount = 0;
$promo_code = $_SESSION['promo_code'] ?? '';
if ($promo_code === 'SALE40') {
    $discount = $subtotal * 0.4;
}
$tax = ($subtotal - $discount) * 0.2; // 20% tax
$total = $subtotal - $discount + $tax;

// Handle form submission
$form_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate required fields
    $required_fields = ['email', 'firstName', 'lastName', 'address', 'city', 'country', 'postalCode'];
    $missing_fields = [];
    
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            $missing_fields[] = $field;
        }
    }
    
    if (!empty($missing_fields)) {
        $form_error = 'Please fill in all required fields: ' . implode(', ', $missing_fields);
    } else {
        // Store form data in session
        $_SESSION['checkout_data'] = $_POST;
        
        // Redirect to Stripe or process payment
        // For now, redirect to confirmation
        header('Location: confirmation.php');
        exit;
    }
}

// Pre-fill form data from session if available
$form_data = $_SESSION['checkout_data'] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Checkout - Velvet Vogue</title>
    <link rel="icon" type="image/png" href="assets/logo.png">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="index.css" />
</head>
<body>
    <div class="promo-banner">
        <p>USE CODE: <strong>SALE40</strong> AT CHECKOUT FOR 40% OFF!</p>
        <button class="promo-close" onclick="this.parentElement.style.display='none'">
            <i class="bx bx-x"></i>
        </button>
    </div>

    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="index.html">Velvet Vogue</a>
                </div>

                <nav class="nav">
                    <ul class="nav-menu">
                        <li class="nav-item">
                            <a href="newarrivals.html" class="nav-link">New Arrivals</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a href="shop.html" class="nav-link">Shop <i class="bx bx-chevron-down"></i></a>
                            <div class="dropdown-menu">
                                <div class="dropdown-content">
                                    <div class="dropdown-section">
                                        <h4>Featured</h4>
                                        <ul>
                                            <li><a href="ss25-collection.html">SS25 Collection</a></li>
                                        </ul>
                                    </div>
                                    <div class="dropdown-section">
                                        <h4>Clothing</h4>
                                        <ul>
                                            <li><a href="shop.html">All Clothing</a></li>
                                            <li><a href="men.html">Men</a></li>
                                            <li><a href="women.html">Women</a></li>
                                        </ul>
                                    </div>
                                    <div class="dropdown-section">
                                        <h4>Accessories</h4>
                                        <ul>
                                            <li><a href="accessories.html">All Accessories</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a href="offers.html" class="nav-link">Offers</a>
                        </li>
                        <li class="nav-item">
                            <a href="about.html" class="nav-link">About</a>
                        </li>
                    </ul>
                </nav>

                <div class="header-actions">
                    <button class="search-btn">
                        <i class='bx bx-search'></i>
                    </button>
                    <a href="wishlist.html" class="wishlist-btn">
                        <i class='bx bxs-heart'></i>
                        <span class="wishlist-count">0</span>
                    </a>
                    <a href="login.html" class="account-btn">
                        <i class="bx bx-user"></i>
                    </a>
                    <a href="cart.html" class="cart-btn">
                        <i class="bx bx-cart"></i>
                        <span class="cart-count">2</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Checkout Page Content -->
    <main class="checkout-main">
        <div class="container">
            <!-- Checkout Header -->
            <div class="checkout-header">
                <h1 class="checkout-title">Checkout</h1>
                <div class="checkout-steps">
                    <div class="step active">
                        <span class="step-number">1</span>
                        <span class="step-label">Information</span>
                    </div>
                    <div class="step">
                        <span class="step-number">2</span>
                        <span class="step-label">Payment</span>
                    </div>
                    <div class="step">
                        <span class="step-number">3</span>
                        <span class="step-label">Complete</span>
                    </div>
                </div>
            </div>

            <?php if ($form_error): ?>
            <div class="error-message">
                <div class="error-content">
                    <i class="bx bx-error-circle"></i>
                    <p><?php echo htmlspecialchars($form_error); ?></p>
                </div>
            </div>
            <?php endif; ?>

            <!-- Checkout Content -->
            <div class="checkout-content">
                <!-- Checkout Form -->
                <form class="checkout-form-section" id="checkoutForm" method="post" action="checkout.php">
                    <!-- Contact Information -->
                    <div class="form-section">
                        <div class="section-header">
                            <h3>Contact Information</h3>
                            <p>Already have an account? <a href="login.html" class="login-link">Sign in</a></p>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email address</label>
                            <input type="email" id="email" name="email" autocomplete="email" 
                                   value="<?php echo htmlspecialchars($form_data['email'] ?? ''); ?>" required>
                        </div>

                        <div class="form-group checkbox-group">
                            <input type="checkbox" id="newsletter" name="newsletter" 
                                   <?php echo isset($form_data['newsletter']) ? 'checked' : ''; ?>>
                            <label for="newsletter">Keep me updated with offers and news</label>
                        </div>
                    </div>

                    <!-- Shipping Address -->
                    <div class="form-section">
                        <div class="section-header">
                            <h3>Shipping Address</h3>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="firstName">First name</label>
                                <input type="text" id="firstName" name="firstName" autocomplete="given-name" 
                                       maxlength="50" value="<?php echo htmlspecialchars($form_data['firstName'] ?? ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="lastName">Last name</label>
                                <input type="text" id="lastName" name="lastName" autocomplete="family-name" 
                                       maxlength="50" value="<?php echo htmlspecialchars($form_data['lastName'] ?? ''); ?>" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="address">Address</label>
                            <input type="text" id="address" name="address" autocomplete="address-line1" 
                                   maxlength="100" value="<?php echo htmlspecialchars($form_data['address'] ?? ''); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="apartment">Apartment, suite, etc. (optional)</label>
                            <input type="text" id="apartment" name="apartment" autocomplete="address-line2" 
                                   maxlength="50" value="<?php echo htmlspecialchars($form_data['apartment'] ?? ''); ?>">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="city">City</label>
                                <input type="text" id="city" name="city" autocomplete="address-level2" 
                                       maxlength="50" value="<?php echo htmlspecialchars($form_data['city'] ?? ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="country">Country/Region</label>
                                <select id="country" name="country" autocomplete="country" required>
                                    <option value="">Select country</option>
                                    <option value="US" <?php echo ($form_data['country'] ?? '') === 'US' ? 'selected' : ''; ?>>United States</option>
                                    <option value="CA" <?php echo ($form_data['country'] ?? '') === 'CA' ? 'selected' : ''; ?>>Canada</option>
                                    <option value="GB" <?php echo ($form_data['country'] ?? '') === 'GB' ? 'selected' : ''; ?>>United Kingdom</option>
                                    <option value="FR" <?php echo ($form_data['country'] ?? '') === 'FR' ? 'selected' : ''; ?>>France</option>
                                    <option value="DE" <?php echo ($form_data['country'] ?? '') === 'DE' ? 'selected' : ''; ?>>Germany</option>
                                    <option value="IT" <?php echo ($form_data['country'] ?? '') === 'IT' ? 'selected' : ''; ?>>Italy</option>
                                    <option value="ES" <?php echo ($form_data['country'] ?? '') === 'ES' ? 'selected' : ''; ?>>Spain</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="postalCode">Postal code</label>
                                <input type="text" id="postalCode" name="postalCode" autocomplete="postal-code" 
                                       pattern="[A-Za-z0-9\s\-]+" inputmode="text" maxlength="10" 
                                       value="<?php echo htmlspecialchars($form_data['postalCode'] ?? ''); ?>" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone (optional)</label>
                            <input type="tel" id="phone" name="phone" autocomplete="tel" 
                                   pattern="[0-9\+\-\s\(\)]+" inputmode="tel" maxlength="15" 
                                   value="<?php echo htmlspecialchars($form_data['phone'] ?? ''); ?>">
                        </div>
                    </div>

                    <!-- Shipping Options -->
                    <div class="form-section">
                        <div class="section-header">
                            <h3>Shipping Method</h3>
                        </div>
                        
                        <fieldset class="shipping-options">
                            <legend class="visually-hidden">Shipping Options</legend>
                            <div class="shipping-option">
                                <input type="radio" id="standard" name="shippingOption" value="standard" 
                                       <?php echo ($form_data['shippingOption'] ?? 'standard') === 'standard' ? 'checked' : ''; ?>>
                                <label for="standard">
                                    <div class="option-info">
                                        <span class="option-name">Standard Shipping</span>
                                        <span class="option-time">5-7 business days</span>
                                    </div>
                                    <span class="option-price">Free</span>
                                </label>
                            </div>
                            <div class="shipping-option">
                                <input type="radio" id="express" name="shippingOption" value="express"
                                       <?php echo ($form_data['shippingOption'] ?? '') === 'express' ? 'checked' : ''; ?>>
                                <label for="express">
                                    <div class="option-info">
                                        <span class="option-name">Express Shipping</span>
                                        <span class="option-time">2-3 business days</span>
                                    </div>
                                    <span class="option-price">€15.00</span>
                                </label>
                            </div>
                        </fieldset>
                    </div>

                    <!-- Payment Method -->
                    <div class="form-section">
                        <div class="section-header">
                            <h3>Payment</h3>
                        </div>
                        
                        <fieldset class="payment-methods">
                            <legend class="visually-hidden">Payment Methods</legend>
                            <div class="payment-method">
                                <input type="radio" id="card" name="paymentMethod" value="card" checked>
                                <label for="card">
                                    <i class="bx bx-credit-card"></i>
                                    Credit Card
                                </label>
                            </div>
                        </fieldset>

                        <div class="card-details">
                            <div class="secure-payment-notice">
                                <i class="bx bx-shield-check"></i>
                                <p>Your payment will be processed securely by our payment provider. Card details will be collected on the next page using bank-level encryption.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Billing Address -->
                    <div class="form-section">
                        <div class="form-group checkbox-group">
                            <input type="checkbox" id="sameBilling" name="sameBilling" checked>
                            <label for="sameBilling">Billing address is the same as shipping address</label>
                        </div>
                    </div>

                    <!-- Promo Code -->
                    <div class="form-section promo-section">
                        <div class="promo-input">
                            <input type="text" id="promoCode" name="promoCode" placeholder="Enter promo code" 
                                   value="<?php echo htmlspecialchars($promo_code); ?>">
                            <button type="button" class="apply-promo-btn" onclick="applyPromoCode()">Apply</button>
                        </div>
                        <?php if ($promo_code === 'SALE40'): ?>
                        <div class="promo-success">
                            <i class="bx bx-check-circle"></i>
                            <span>Promo code applied! 40% off your order.</span>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Form Actions -->
                    <div class="form-actions">
                        <button type="submit" class="continue-btn">Continue to Payment</button>
                    </div>
                </form>

                <!-- Order Summary -->
                <div class="order-summary">
                    <div class="summary-card">
                        <h3>Order Summary</h3>
                        
                        <div class="order-items">
                            <?php foreach ($products as $product): ?>
                            <div class="order-item">
                                <div class="item-image">
                                    <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>">
                                </div>
                                <div class="item-details">
                                    <h4><?php echo htmlspecialchars($product['name']); ?></h4>
                                    <p>Size: <?php echo htmlspecialchars($product['size']); ?>, 
                                       Color: <?php echo htmlspecialchars($product['color']); ?></p>
                                    <div class="item-quantity">
                                        <span>Qty: 1</span>
                                    </div>
                                </div>
                                <div class="item-price">€<?php echo number_format($product['price'], 2); ?></div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="order-totals">
                            <div class="total-row">
                                <span>Subtotal</span>
                                <span>€<?php echo number_format($subtotal, 2); ?></span>
                            </div>
                            <div class="total-row">
                                <span>Shipping</span>
                                <span>Free</span>
                            </div>
                            <?php if ($discount > 0): ?>
                            <div class="total-row discount-row">
                                <span>Discount (<?php echo htmlspecialchars($promo_code); ?>)</span>
                                <span>-€<?php echo number_format($discount, 2); ?></span>
                            </div>
                            <?php endif; ?>
                            <div class="total-row tax-row">
                                <span>Tax</span>
                                <span>€<?php echo number_format($tax, 2); ?></span>
                            </div>
                            <div class="total-row final-total">
                                <span>Total</span>
                                <span>€<?php echo number_format($total, 2); ?></span>
                            </div>
                        </div>

                        <button type="submit" form="checkoutForm" class="complete-order-btn">
                            <i class="bx bx-lock-alt"></i>
                            Complete Order
                        </button>

                        <div class="security-note">
                            <i class="bx bx-shield-check"></i>
                            <span>Your payment information is secure and encrypted</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-content">
                <div class="footer-brand">
                    <div class="brand-logo">
                        <h3 class="brand-name">Velvet Vogue</h3>
                    </div>
                    <p class="brand-description">
                        LUXURIOUS, CONTEMPORARY APPEAL FOR
                    </p>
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

                <div class="footer-nav">
                    <div class="nav-column">
                        <h4 class="nav-title">Company</h4>
                        <ul class="nav-links">
                            <li><a href="about.html">About Us</a></li>
                            <li><a href="#">Services</a></li>
                            <li><a href="#">Community</a></li>
                            <li><a href="#">Testimonial</a></li>
                        </ul>
                    </div>

                    <div class="nav-column">
                        <h4 class="nav-title">Support</h4>
                        <ul class="nav-links">
                            <li><a href="#">Help Center</a></li>
                            <li><a href="https://x.com/">Tweet @ Us</a></li>
                            <li><a href="#">Feedback</a></li>
                        </ul>
                    </div>

                    <div class="nav-column">
                        <h4 class="nav-title">Contact Us</h4>
                        <ul class="nav-links contact-info">
                            <li class="contact-item">
                                <i class="bx bx-phone"></i>
                                <a href="tel:+94760084447">(+94) 76 008 4447</a>
                            </li>
                            <li class="contact-item">
                                <i class="bx bx-envelope"></i>
                                <a href="mailto:velvetvogue@gmail.com">velvetvogue@mail.com</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="footer-container">
                    <p>&copy; 2024 Velvet Vogue. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script>
        function applyPromoCode() {
            const promoCode = document.getElementById('promoCode').value;
            if (promoCode.trim()) {
                // Create a form to submit the promo code
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'checkout.php';
                
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'apply_promo';
                input.value = promoCode;
                
                form.appendChild(input);
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>

<?php
// Handle promo code application
if (isset($_POST['apply_promo'])) {
    $_SESSION['promo_code'] = $_POST['apply_promo'];
    header('Location: checkout.php');
    exit;
}
?>