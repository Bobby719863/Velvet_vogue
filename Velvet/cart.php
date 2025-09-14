<?php
session_start();
require_once __DIR__ . '/config/database.php';

$session_id = session_id();

// Get cart items with product details
$stmt = $pdo->prepare("
    SELECT c.*, p.name, p.description, p.price, p.image_url, p.category, p.subcategory, p.stock_quantity
    FROM cart c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.session_id = ?
    ORDER BY c.created_at DESC
");
$stmt->execute([$session_id]);
$cart_items = $stmt->fetchAll();

// Calculate totals
$subtotal = 0;
$total_items = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
    $total_items += $item['quantity'];
}

$shipping = $subtotal >= 75 ? 0 : 9.99;
$tax = $subtotal * 0.20; // 20% VAT
$total = $subtotal + $shipping + $tax;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Velvet Vogue</title>
    <link rel="stylesheet" href="css/products-style.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>
<body>
    <!-- Promotional Banner -->
    <div class="promo-banner">
        Free shipping on orders over €75 | New Collection Available Now
        <button class="promo-close">&times;</button>
    </div>

    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="index.php">Velvet Vogue</a>
                </div>
                
                <nav class="nav-menu">
                    <li class="dropdown">
                        <a href="#" class="nav-link">
                            Women <i class="bx bx-chevron-down"></i>
                        </a>
                        <div class="dropdown-menu">
                            <div class="dropdown-content">
                                <div class="dropdown-section">
                                    <h4>Clothing</h4>
                                    <ul>
                                        <li><a href="#">Dresses</a></li>
                                        <li><a href="#">Tops & Blouses</a></li>
                                        <li><a href="#">Jackets & Coats</a></li>
                                        <li><a href="#">Pants & Skirts</a></li>
                                    </ul>
                                </div>
                                <div class="dropdown-section">
                                    <h4>Accessories</h4>
                                    <ul>
                                        <li><a href="#">Handbags</a></li>
                                        <li><a href="#">Jewelry</a></li>
                                        <li><a href="#">Scarves</a></li>
                                        <li><a href="#">Shoes</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="dropdown">
                        <a href="#" class="nav-link">
                            Men <i class="bx bx-chevron-down"></i>
                        </a>
                        <div class="dropdown-menu">
                            <div class="dropdown-content">
                                <div class="dropdown-section">
                                    <h4>Clothing</h4>
                                    <ul>
                                        <li><a href="#">Shirts</a></li>
                                        <li><a href="#">Suits</a></li>
                                        <li><a href="#">Jackets</a></li>
                                        <li><a href="#">Pants</a></li>
                                    </ul>
                                </div>
                                <div class="dropdown-section">
                                    <h4>Accessories</h4>
                                    <ul>
                                        <li><a href="#">Watches</a></li>
                                        <li><a href="#">Belts</a></li>
                                        <li><a href="#">Ties</a></li>
                                        <li><a href="#">Shoes</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li><a href="products.php" class="nav-link">All Products</a></li>
                    <li><a href="#" class="nav-link">Sale</a></li>
                </nav>
                
                <div class="header-actions">
                    <button type="button">
                        <i class="bx bx-search"></i>
                    </button>
                    <a href="cart.php" class="cart-icon">
                        <i class="bx bx-shopping-bag"></i>
                        <span class="cart-count"><?php echo $total_items; ?></span>
                    </a>
                    <a href="admin/login.php">
                        <i class="bx bx-user"></i>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Cart Hero Section -->
    <section class="products-hero">
        <div class="container">
            <h1>Shopping Cart</h1>
            <p>Review your luxury selections and complete your purchase. Your sophisticated style awaits.</p>
        </div>
    </section>

    <!-- Cart Actions -->
    <section class="products-filters">
        <div class="container">
            <div class="filters-container">
                <div class="filter-group">
                    <span style="font-weight: 500; color: var(--primary-color);">
                        <?php echo $total_items; ?> items in your cart
                    </span>
                </div>
                
                <div class="filter-group">
                    <a href="products.php" class="btn btn-secondary" style="text-decoration: none;">
                        <i class="bx bx-plus"></i>
                        Continue Shopping
                    </a>
                </div>
                
                <?php if (!empty($cart_items)): ?>
                <div class="filter-group">
                    <button onclick="clearCart()" class="btn" style="background: #e74c3c; color: white;">
                        <i class="bx bx-trash"></i>
                        Clear Cart
                    </button>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Cart Content -->
    <section class="products-section">
        <div class="container">
            <?php if (!empty($cart_items)): ?>
            <div class="cart-layout">
                <!-- Cart Items -->
                <div class="cart-items">
                    <div class="products-grid" id="cart-grid">
                        <?php foreach ($cart_items as $item): ?>
                            <div class="product-card cart-item" data-cart-id="<?php echo $item['id']; ?>" data-price="<?php echo $item['price']; ?>">
                                <div class="cart-badge">
                                    <i class="bx bx-shopping-cart" style="color: #27ae60; font-size: 18px;"></i>
                                </div>
                                
                                <img src="<?php echo htmlspecialchars($item['image_url'], ENT_QUOTES, 'UTF-8'); ?>" 
                                     alt="<?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?>" 
                                     class="product-image"
                                     onerror="this.src='assets/placeholder-product.jpg'">
                                
                                <div class="product-info">
                                    <div class="product-category">
                                        <?php echo htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8'); ?>
                                        <?php if ($item['subcategory']): ?>
                                            - <?php echo htmlspecialchars($item['subcategory'], ENT_QUOTES, 'UTF-8'); ?>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <h3 class="product-name">
                                        <?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?>
                                    </h3>
                                    
                                    <p class="product-description">
                                        <?php echo htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8'); ?>
                                    </p>
                                    
                                    <div class="product-details">
                                        <span class="product-price">€<?php echo number_format($item['price'], 2); ?></span>
                                        <span class="product-stock <?php echo $item['stock_quantity'] < 10 ? 'low' : ''; ?>">
                                            <?php echo $item['stock_quantity']; ?> in stock
                                        </span>
                                    </div>
                                    
                                    <!-- Selected Options -->
                                    <?php if ($item['size'] || $item['color']): ?>
                                    <div class="selected-options">
                                        <?php if ($item['size']): ?>
                                        <div class="selected-option">
                                            <strong>Size:</strong> <?php echo htmlspecialchars($item['size'], ENT_QUOTES, 'UTF-8'); ?>
                                        </div>
                                        <?php endif; ?>
                                        <?php if ($item['color']): ?>
                                        <div class="selected-option">
                                            <strong>Color:</strong> <?php echo htmlspecialchars($item['color'], ENT_QUOTES, 'UTF-8'); ?>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <!-- Quantity Controls -->
                                    <div class="quantity-controls">
                                        <span class="quantity-label">Quantity:</span>
                                        <div class="quantity-input">
                                            <button onclick="updateQuantity(<?php echo $item['id']; ?>, -1)" class="qty-btn">-</button>
                                            <input type="number" 
                                                   value="<?php echo $item['quantity']; ?>" 
                                                   min="1" 
                                                   max="<?php echo $item['stock_quantity']; ?>"
                                                   onchange="updateQuantity(<?php echo $item['id']; ?>, 0, this.value)"
                                                   class="qty-input">
                                            <button onclick="updateQuantity(<?php echo $item['id']; ?>, 1)" class="qty-btn">+</button>
                                        </div>
                                    </div>
                                    
                                    <div class="item-total">
                                        <strong>Item Total: €<?php echo number_format($item['price'] * $item['quantity'], 2); ?></strong>
                                    </div>
                                    
                                    <div class="product-actions">
                                        <button class="btn btn-secondary" onclick="moveToWishlist(<?php echo $item['product_id']; ?>, <?php echo $item['id']; ?>)">
                                            <i class="bx bx-heart"></i>
                                            Save for Later
                                        </button>
                                        <button class="btn btn-secondary" onclick="removeFromCart(<?php echo $item['id']; ?>)">
                                            <i class="bx bx-trash"></i>
                                            Remove
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="cart-summary">
                    <div class="summary-card">
                        <h3>Order Summary</h3>
                        
                        <div class="summary-line">
                            <span>Subtotal (<?php echo $total_items; ?> items)</span>
                            <span>€<?php echo number_format($subtotal, 2); ?></span>
                        </div>
                        
                        <div class="summary-line">
                            <span>Shipping</span>
                            <span><?php echo $shipping > 0 ? '€' . number_format($shipping, 2) : 'FREE'; ?></span>
                        </div>
                        
                        <?php if ($shipping > 0): ?>
                        <div class="shipping-note">
                            <small>Add €<?php echo number_format(75 - $subtotal, 2); ?> more for free shipping</small>
                        </div>
                        <?php endif; ?>
                        
                        <div class="summary-line">
                            <span>Tax (VAT 20%)</span>
                            <span>€<?php echo number_format($tax, 2); ?></span>
                        </div>
                        
                        <hr style="margin: 15px 0; border: 1px solid var(--border-color);">
                        
                        <div class="summary-line total">
                            <span><strong>Total</strong></span>
                            <span><strong>€<?php echo number_format($total, 2); ?></strong></span>
                        </div>
                        
                        <button class="btn btn-primary checkout-btn" onclick="proceedToCheckout()">
                            <i class="bx bx-credit-card"></i>
                            Proceed to Checkout
                        </button>
                        
                        <div class="security-badges">
                            <div class="security-item">
                                <i class="bx bx-lock-alt"></i>
                                <span>Secure Checkout</span>
                            </div>
                            <div class="security-item">
                                <i class="bx bx-credit-card"></i>
                                <span>All Cards Accepted</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <div style="text-align: center; padding: 80px 0;">
                <i class="bx bx-shopping-cart" style="font-size: 64px; color: var(--border-color); margin-bottom: 20px;"></i>
                <h3>Your cart is empty</h3>
                <p style="margin-bottom: 30px; color: var(--secondary-color);">Discover our luxury collection and find your perfect pieces.</p>
                <a href="products.php" class="btn btn-primary">
                    <i class="bx bx-plus"></i>
                    Start Shopping
                </a>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <style>
    .cart-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: rgba(255, 255, 255, 0.9);
        border-radius: 50%;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }
    
    .cart-layout {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 40px;
        margin-top: 30px;
    }
    
    .cart-items {
        min-height: 400px;
    }
    
    .cart-summary {
        position: sticky;
        top: 20px;
        height: fit-content;
    }
    
    .summary-card {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }
    
    .summary-card h3 {
        margin-bottom: 20px;
        font-size: 20px;
        color: var(--primary-color);
    }
    
    .summary-line {
        display: flex;
        justify-content: space-between;
        margin-bottom: 12px;
        font-size: 14px;
    }
    
    .summary-line.total {
        font-size: 18px;
        color: var(--primary-color);
    }
    
    .shipping-note {
        margin: 10px 0;
        padding: 8px 12px;
        background: #f8f9fa;
        border-radius: 6px;
        color: var(--secondary-color);
    }
    
    .checkout-btn {
        width: 100%;
        margin: 20px 0;
        padding: 15px;
        font-size: 16px;
        font-weight: 600;
    }
    
    .security-badges {
        display: flex;
        justify-content: space-between;
        margin-top: 15px;
    }
    
    .security-item {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 12px;
        color: var(--secondary-color);
    }
    
    .selected-options {
        margin: 10px 0;
        padding: 10px;
        background: #f8f9fa;
        border-radius: 6px;
    }
    
    .selected-option {
        font-size: 12px;
        margin-bottom: 5px;
    }
    
    .quantity-controls {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 15px 0;
    }
    
    .quantity-label {
        font-size: 12px;
        font-weight: 500;
    }
    
    .quantity-input {
        display: flex;
        align-items: center;
        border: 1px solid var(--border-color);
        border-radius: 6px;
        overflow: hidden;
    }
    
    .qty-btn {
        border: none;
        background: var(--border-color);
        width: 32px;
        height: 32px;
        cursor: pointer;
        font-size: 16px;
        font-weight: bold;
    }
    
    .qty-btn:hover {
        background: var(--secondary-color);
        color: white;
    }
    
    .qty-input {
        border: none;
        width: 50px;
        height: 32px;
        text-align: center;
        font-size: 14px;
    }
    
    .item-total {
        margin: 10px 0;
        font-size: 14px;
        color: var(--primary-color);
    }
    
    @media (max-width: 768px) {
        .cart-layout {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        .cart-summary {
            position: static;
        }
    }
    </style>

    <script>
        // Close promo banner
        document.querySelector('.promo-close').addEventListener('click', function() {
            document.querySelector('.promo-banner').style.display = 'none';
        });
        
        // Update quantity function
        function updateQuantity(cartId, change, newValue = null) {
            const currentInput = document.querySelector(`[data-cart-id="${cartId}"] .qty-input`);
            let quantity = newValue ? parseInt(newValue) : parseInt(currentInput.value) + change;
            
            if (quantity < 1) quantity = 1;
            
            // Send update request
            fetch('cart_handler.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=update&cart_id=${cartId}&quantity=${quantity}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload(); // Refresh to update totals
                } else {
                    alert('Failed to update quantity');
                }
            });
        }
        
        // Remove from cart
        function removeFromCart(cartId) {
            if (confirm('Remove this item from your cart?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'cart_handler.php';
                
                const actionInput = document.createElement('input');
                actionInput.type = 'hidden';
                actionInput.name = 'action';
                actionInput.value = 'remove';
                
                const idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = 'cart_id';
                idInput.value = cartId;
                
                form.appendChild(actionInput);
                form.appendChild(idInput);
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        // Move to wishlist
        function moveToWishlist(productId, cartId) {
            if (confirm('Move this item to your wishlist?')) {
                fetch('cart_handler.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `action=move_to_wishlist&cart_id=${cartId}&product_id=${productId}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Failed to move item to wishlist');
                    }
                });
            }
        }
        
        // Clear cart
        function clearCart() {
            if (confirm('Are you sure you want to clear your entire cart?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'cart_handler.php';
                
                const actionInput = document.createElement('input');
                actionInput.type = 'hidden';
                actionInput.name = 'action';
                actionInput.value = 'clear';
                
                form.appendChild(actionInput);
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        // Proceed to checkout
        function proceedToCheckout() {
            alert('Checkout functionality would be implemented here');
            // Here you would redirect to checkout page
        }
    </script>
</body>
</html>