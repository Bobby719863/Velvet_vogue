<?php
session_start();
require_once __DIR__ . '/config/database.php';

// For demo purposes, we'll show some sample wishlist items
// In a real implementation, this would be based on user sessions or login
$session_id = session_id();

// Get wishlist items with product details
$stmt = $pdo->prepare("
    SELECT p.*, w.id as wishlist_id, w.created_at as added_date
    FROM wishlist w 
    JOIN products p ON w.product_id = p.id 
    WHERE w.session_id = ?
    ORDER BY w.created_at DESC
");
$stmt->execute([$session_id]);
$wishlist_items = $stmt->fetchAll();

// If no items in wishlist, add some sample items for demo
if (empty($wishlist_items)) {
    // Add sample wishlist items
    $sample_products = [1, 2, 3]; // Product IDs
    foreach ($sample_products as $product_id) {
        $stmt = $pdo->prepare("INSERT INTO wishlist (session_id, product_id) VALUES (?, ?)");
        $stmt->execute([$session_id, $product_id]);
    }
    
    // Fetch again
    $stmt = $pdo->prepare("
        SELECT p.*, w.id as wishlist_id, w.created_at as added_date
        FROM wishlist w 
        JOIN products p ON w.product_id = p.id 
        WHERE w.session_id = ?
        ORDER BY w.created_at DESC
    ");
    $stmt->execute([$session_id]);
    $wishlist_items = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist - Velvet Vogue</title>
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
                    <a href="#" class="cart-icon">
                        <i class="bx bx-shopping-bag"></i>
                        <span class="cart-count">0</span>
                    </a>
                    <a href="admin/login.php">
                        <i class="bx bx-user"></i>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Wishlist Hero Section -->
    <section class="products-hero">
        <div class="container">
            <h1>My Wishlist</h1>
            <p>Your carefully curated collection of luxury pieces. Save your favorites and make them yours when you're ready.</p>
        </div>
    </section>

    <!-- Wishlist Actions -->
    <section class="products-filters">
        <div class="container">
            <div class="filters-container">
                <div class="filter-group">
                    <span style="font-weight: 500; color: var(--primary-color);">
                        <?php echo count($wishlist_items); ?> items in your wishlist
                    </span>
                </div>
                
                <div class="filter-group">
                    <a href="products.php" class="btn btn-secondary" style="text-decoration: none;">
                        <i class="bx bx-plus"></i>
                        Continue Shopping
                    </a>
                </div>
                
                <div class="filter-group">
                    <button onclick="moveAllToCart()" class="btn btn-primary">
                        <i class="bx bx-cart-add"></i>
                        Add All to Cart
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Wishlist Grid Section -->
    <section class="products-section">
        <div class="container">
            <?php if (!empty($wishlist_items)): ?>
            <div class="products-grid" id="wishlist-grid">
                <?php foreach ($wishlist_items as $item): ?>
                    <div class="product-card" data-category="<?php echo htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8'); ?>" data-price="<?php echo $item['price']; ?>" data-wishlist-id="<?php echo $item['wishlist_id']; ?>">
                        <?php if ($item['stock_quantity'] < 10): ?>
                            <div class="status-badge low-stock">Low Stock</div>
                        <?php endif; ?>
                        
                        <div class="wishlist-badge">
                            <i class="bx bx-heart" style="color: #e74c3c; font-size: 20px;"></i>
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
                            
                            <div class="wishlist-date">
                                <small style="color: var(--text-light); font-size: 11px;">
                                    Added <?php echo date('M j, Y', strtotime($item['added_date'])); ?>
                                </small>
                            </div>
                            
                            <?php if ($item['sizes'] || $item['colors']): ?>
                            <div class="product-variants">
                                <?php if ($item['sizes']): ?>
                                <div class="variant-group">
                                    <span class="variant-label">Sizes:</span>
                                    <div class="variant-options">
                                        <?php 
                                        $sizes = explode(',', $item['sizes']);
                                        foreach ($sizes as $size): 
                                        ?>
                                            <span class="variant-option"><?php echo trim(htmlspecialchars($size, ENT_QUOTES, 'UTF-8')); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <?php endif; ?>
                                
                                <?php if ($item['colors']): ?>
                                <div class="variant-group">
                                    <span class="variant-label">Colors:</span>
                                    <div class="variant-options">
                                        <?php 
                                        $colors = explode(',', $item['colors']);
                                        foreach ($colors as $color): 
                                        ?>
                                            <span class="variant-option"><?php echo trim(htmlspecialchars($color, ENT_QUOTES, 'UTF-8')); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>
                            
                            <div class="product-actions">
                                <button class="btn btn-primary" onclick="addToCart(<?php echo $item['id']; ?>)">
                                    <i class="bx bx-cart-add"></i>
                                    Add to Cart
                                </button>
                                <button class="btn btn-secondary" onclick="removeFromWishlist(<?php echo $item['wishlist_id']; ?>)">
                                    <i class="bx bx-x"></i>
                                    Remove
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div style="text-align: center; padding: 80px 0;">
                <i class="bx bx-heart" style="font-size: 64px; color: var(--border-color); margin-bottom: 20px;"></i>
                <h3>Your wishlist is empty</h3>
                <p style="margin-bottom: 30px; color: var(--secondary-color);">Discover our collection and save your favorite pieces for later.</p>
                <a href="products.php" class="btn btn-primary">
                    <i class="bx bx-plus"></i>
                    Start Shopping
                </a>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <style>
    .wishlist-badge {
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
    
    .wishlist-date {
        margin-bottom: 15px;
    }
    
    .product-card {
        position: relative;
    }
    </style>

    <script>
        // Close promo banner
        document.querySelector('.promo-close').addEventListener('click', function() {
            document.querySelector('.promo-banner').style.display = 'none';
        });
        
        // Add to cart functionality
        function addToCart(productId) {
            alert('Add to cart functionality - Product ID: ' + productId);
            // Here you would implement actual cart functionality
        }
        
        // Remove from wishlist functionality
        function removeFromWishlist(wishlistId) {
            if (confirm('Remove this item from your wishlist?')) {
                // Create form to submit removal
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'wishlist_handler.php';
                
                const actionInput = document.createElement('input');
                actionInput.type = 'hidden';
                actionInput.name = 'action';
                actionInput.value = 'remove';
                
                const idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = 'wishlist_id';
                idInput.value = wishlistId;
                
                form.appendChild(actionInput);
                form.appendChild(idInput);
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        // Add all to cart functionality
        function moveAllToCart() {
            if (confirm('Add all wishlist items to your cart?')) {
                const wishlistIds = [];
                document.querySelectorAll('[data-wishlist-id]').forEach(card => {
                    wishlistIds.push(card.dataset.wishlistId);
                });
                
                alert('Adding ' + wishlistIds.length + ' items to cart...');
                // Here you would implement actual bulk add to cart functionality
            }
        }
    </script>
</body>
</html>