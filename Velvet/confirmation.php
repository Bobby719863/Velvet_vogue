<?php
session_start();

// Get order data from session or generate sample data
$order_data = $_SESSION['checkout_data'] ?? null;
$order_number = $_SESSION['order_number'] ?? 'VV-' . date('Y') . '-' . strtoupper(substr(uniqid(), -6));
$_SESSION['order_number'] = $order_number;

// Calculate order details
$subtotal = 79.95 + 129.95;
$discount = 0;
$promo_code = $_SESSION['promo_code'] ?? '';
if ($promo_code === 'SALE40') {
    $discount = $subtotal * 0.4;
}
$tax = ($subtotal - $discount) * 0.2;
$total = $subtotal - $discount + $tax;

$order_date = date('F j, Y');
$estimated_delivery = date('F j-j, Y', strtotime('+5 days'));

// Product details
$products = [
    [
        'name' => "Men's Brown Utility Shirt",
        'price' => 79.95,
        'image' => 'attached_assets/m2_1757758427269.png',
        'size' => 'M',
        'color' => 'Brown',
        'quantity' => 1
    ],
    [
        'name' => "Women's Cream Utility Blouse", 
        'price' => 129.95,
        'image' => 'attached_assets/w2_1757758430813.png',
        'size' => 'S',
        'color' => 'Cream',
        'quantity' => 1
    ]
];

// Customer info
$customer_name = '';
if ($order_data) {
    $customer_name = trim(($order_data['firstName'] ?? '') . ' ' . ($order_data['lastName'] ?? ''));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Order Confirmation - Velvet Vogue</title>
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
                        <span class="cart-count">0</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Confirmation Page Content -->
    <main class="confirmation-main">
        <div class="container">
            <div class="confirmation-content">
                <div class="confirmation-icon">
                    <i class="bx bx-check-circle"></i>
                </div>
                
                <h1 class="confirmation-title">Order Confirmed!</h1>
                
                <?php if ($customer_name): ?>
                <p class="confirmation-greeting">
                    Thank you <?php echo htmlspecialchars($customer_name); ?>!
                </p>
                <?php endif; ?>
                
                <p class="confirmation-message">
                    Your order has been successfully placed. You will receive a confirmation email shortly with your order details and tracking information.
                </p>
                
                <!-- Order Details -->
                <div class="confirmation-details">
                    <div class="order-info">
                        <h3>Order Information</h3>
                        <div class="info-grid">
                            <div class="info-item">
                                <span class="label">Order Number:</span>
                                <span class="value"><?php echo htmlspecialchars($order_number); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="label">Order Date:</span>
                                <span class="value"><?php echo $order_date; ?></span>
                            </div>
                            <div class="info-item">
                                <span class="label">Total Amount:</span>
                                <span class="value">€<?php echo number_format($total, 2); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="label">Estimated Delivery:</span>
                                <span class="value"><?php echo $estimated_delivery; ?></span>
                            </div>
                            <?php if ($order_data && !empty($order_data['email'])): ?>
                            <div class="info-item">
                                <span class="label">Email:</span>
                                <span class="value"><?php echo htmlspecialchars($order_data['email']); ?></span>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="order-items-section">
                        <h3>Order Items</h3>
                        <div class="confirmation-items">
                            <?php foreach ($products as $product): ?>
                            <div class="confirmation-item">
                                <div class="item-image">
                                    <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>">
                                </div>
                                <div class="item-details">
                                    <h4><?php echo htmlspecialchars($product['name']); ?></h4>
                                    <p>Size: <?php echo htmlspecialchars($product['size']); ?>, 
                                       Color: <?php echo htmlspecialchars($product['color']); ?></p>
                                    <div class="item-quantity">Qty: <?php echo $product['quantity']; ?></div>
                                </div>
                                <div class="item-price">€<?php echo number_format($product['price'], 2); ?></div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Order Totals -->
                    <div class="order-totals-section">
                        <h3>Order Summary</h3>
                        <div class="totals-breakdown">
                            <div class="total-row">
                                <span>Subtotal:</span>
                                <span>€<?php echo number_format($subtotal, 2); ?></span>
                            </div>
                            <div class="total-row">
                                <span>Shipping:</span>
                                <span>Free</span>
                            </div>
                            <?php if ($discount > 0): ?>
                            <div class="total-row discount">
                                <span>Discount (<?php echo htmlspecialchars($promo_code); ?>):</span>
                                <span>-€<?php echo number_format($discount, 2); ?></span>
                            </div>
                            <?php endif; ?>
                            <div class="total-row">
                                <span>Tax:</span>
                                <span>€<?php echo number_format($tax, 2); ?></span>
                            </div>
                            <div class="total-row final">
                                <span><strong>Total:</strong></span>
                                <span><strong>€<?php echo number_format($total, 2); ?></strong></span>
                            </div>
                        </div>
                    </div>

                    <?php if ($order_data): ?>
                    <!-- Shipping Information -->
                    <div class="shipping-info">
                        <h3>Shipping Information</h3>
                        <div class="address-block">
                            <?php if (!empty($order_data['firstName']) || !empty($order_data['lastName'])): ?>
                            <p><strong><?php echo htmlspecialchars(trim(($order_data['firstName'] ?? '') . ' ' . ($order_data['lastName'] ?? ''))); ?></strong></p>
                            <?php endif; ?>
                            
                            <?php if (!empty($order_data['address'])): ?>
                            <p><?php echo htmlspecialchars($order_data['address']); ?></p>
                            <?php endif; ?>
                            
                            <?php if (!empty($order_data['apartment'])): ?>
                            <p><?php echo htmlspecialchars($order_data['apartment']); ?></p>
                            <?php endif; ?>
                            
                            <?php if (!empty($order_data['city']) || !empty($order_data['postalCode'])): ?>
                            <p>
                                <?php echo htmlspecialchars($order_data['city'] ?? ''); ?>
                                <?php if (!empty($order_data['postalCode'])): ?>
                                <?php echo htmlspecialchars($order_data['postalCode']); ?>
                                <?php endif; ?>
                            </p>
                            <?php endif; ?>
                            
                            <?php if (!empty($order_data['country'])): ?>
                            <p><?php echo htmlspecialchars($order_data['country']); ?></p>
                            <?php endif; ?>
                            
                            <?php if (!empty($order_data['phone'])): ?>
                            <p>Phone: <?php echo htmlspecialchars($order_data['phone']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Action Buttons -->
                <div class="confirmation-actions">
                    <a href="index.html" class="continue-shopping-btn">
                        <i class="bx bx-shopping-bag"></i>
                        Continue Shopping
                    </a>
                    <a href="track-order.html" class="track-order-btn">
                        <i class="bx bx-package"></i>
                        Track Your Order
                    </a>
                    <a href="mailto:support@velvetvogue.com?subject=Order <?php echo urlencode($order_number); ?>" class="contact-support-btn">
                        <i class="bx bx-envelope"></i>
                        Contact Support
                    </a>
                </div>

                <!-- Next Steps -->
                <div class="next-steps">
                    <h3>What's Next?</h3>
                    <div class="steps-grid">
                        <div class="step-item">
                            <div class="step-icon">
                                <i class="bx bx-envelope"></i>
                            </div>
                            <div class="step-content">
                                <h4>Email Confirmation</h4>
                                <p>You'll receive an order confirmation email within a few minutes.</p>
                            </div>
                        </div>
                        <div class="step-item">
                            <div class="step-icon">
                                <i class="bx bx-package"></i>
                            </div>
                            <div class="step-content">
                                <h4>Order Processing</h4>
                                <p>We'll start preparing your items for shipment within 24 hours.</p>
                            </div>
                        </div>
                        <div class="step-item">
                            <div class="step-icon">
                                <i class="bx bx-car"></i>
                            </div>
                            <div class="step-content">
                                <h4>Shipping Update</h4>
                                <p>You'll get tracking information once your order ships.</p>
                            </div>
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
        // Clear cart count since order is completed
        document.addEventListener('DOMContentLoaded', function() {
            const cartCount = document.querySelector('.cart-count');
            if (cartCount) {
                cartCount.textContent = '0';
            }
        });
    </script>
</body>
</html>

<?php
// Clear checkout data after displaying confirmation
// Keep order number for tracking purposes
unset($_SESSION['checkout_data']);
?>