<?php
require_once __DIR__ . '/config/database.php';

// Get all active products
$stmt = $pdo->query("SELECT * FROM products WHERE status = 'active' ORDER BY created_at DESC");
$products = $stmt->fetchAll();

// Get unique categories for filter
$stmt = $pdo->query("SELECT DISTINCT category FROM products WHERE status = 'active' ORDER BY category");
$categories = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Products - Velvet Vogue</title>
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

    <!-- Products Hero Section -->
    <section class="products-hero">
        <div class="container">
            <h1>All Products</h1>
            <p>Discover our complete collection of luxury fashion pieces, carefully curated for the modern wardrobe.</p>
        </div>
    </section>

    <!-- Filters Section -->
    <section class="products-filters">
        <div class="container">
            <div class="filters-container">
                <div class="filter-group">
                    <label for="category-filter">Category:</label>
                    <select id="category-filter" class="filter-select">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo htmlspecialchars($category['category'], ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo htmlspecialchars($category['category'], ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="price-filter">Price:</label>
                    <select id="price-filter" class="filter-select">
                        <option value="">All Prices</option>
                        <option value="0-50">€0 - €50</option>
                        <option value="50-100">€50 - €100</option>
                        <option value="100-200">€100 - €200</option>
                        <option value="200+">€200+</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="sort-filter">Sort by:</label>
                    <select id="sort-filter" class="filter-select">
                        <option value="newest">Newest First</option>
                        <option value="price-low">Price: Low to High</option>
                        <option value="price-high">Price: High to Low</option>
                        <option value="name">Name A-Z</option>
                    </select>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Grid Section -->
    <section class="products-section">
        <div class="container">
            <div class="products-grid" id="products-grid">
                <?php foreach ($products as $product): ?>
                    <div class="product-card" data-category="<?php echo htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8'); ?>" data-price="<?php echo $product['price']; ?>">
                        <?php if ($product['stock_quantity'] < 10): ?>
                            <div class="status-badge low-stock">Low Stock</div>
                        <?php endif; ?>
                        
                        <img src="<?php echo htmlspecialchars($product['image_url'], ENT_QUOTES, 'UTF-8'); ?>" 
                             alt="<?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>" 
                             class="product-image"
                             onerror="this.src='assets/placeholder-product.jpg'">
                        
                        <div class="product-info">
                            <div class="product-category">
                                <?php echo htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8'); ?>
                                <?php if ($product['subcategory']): ?>
                                    - <?php echo htmlspecialchars($product['subcategory'], ENT_QUOTES, 'UTF-8'); ?>
                                <?php endif; ?>
                            </div>
                            
                            <h3 class="product-name">
                                <?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>
                            </h3>
                            
                            <p class="product-description">
                                <?php echo htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8'); ?>
                            </p>
                            
                            <div class="product-details">
                                <span class="product-price">€<?php echo number_format($product['price'], 2); ?></span>
                                <span class="product-stock <?php echo $product['stock_quantity'] < 10 ? 'low' : ''; ?>">
                                    <?php echo $product['stock_quantity']; ?> in stock
                                </span>
                            </div>
                            
                            <?php if ($product['sizes'] || $product['colors']): ?>
                            <div class="product-variants">
                                <?php if ($product['sizes']): ?>
                                <div class="variant-group">
                                    <span class="variant-label">Sizes:</span>
                                    <div class="variant-options">
                                        <?php 
                                        $sizes = explode(',', $product['sizes']);
                                        foreach ($sizes as $size): 
                                        ?>
                                            <span class="variant-option"><?php echo trim(htmlspecialchars($size, ENT_QUOTES, 'UTF-8')); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <?php endif; ?>
                                
                                <?php if ($product['colors']): ?>
                                <div class="variant-group">
                                    <span class="variant-label">Colors:</span>
                                    <div class="variant-options">
                                        <?php 
                                        $colors = explode(',', $product['colors']);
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
                                <button class="btn btn-primary" onclick="addToCart(<?php echo $product['id']; ?>)">
                                    <i class="bx bx-cart-add"></i>
                                    Add to Cart
                                </button>
                                <button class="btn btn-secondary" onclick="viewProduct(<?php echo $product['id']; ?>)">
                                    <i class="bx bx-show"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <?php if (empty($products)): ?>
            <div style="text-align: center; padding: 60px 0;">
                <h3>No products found</h3>
                <p>There are currently no products available. Please check back later.</p>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <script>
        // Filter functionality
        document.addEventListener('DOMContentLoaded', function() {
            const categoryFilter = document.getElementById('category-filter');
            const priceFilter = document.getElementById('price-filter');
            const sortFilter = document.getElementById('sort-filter');
            const productsGrid = document.getElementById('products-grid');
            
            function filterProducts() {
                const cards = Array.from(productsGrid.querySelectorAll('.product-card'));
                const selectedCategory = categoryFilter.value;
                const selectedPriceRange = priceFilter.value;
                const selectedSort = sortFilter.value;
                
                // Filter cards
                cards.forEach(card => {
                    let show = true;
                    
                    // Category filter
                    if (selectedCategory && card.dataset.category !== selectedCategory) {
                        show = false;
                    }
                    
                    // Price filter
                    if (selectedPriceRange) {
                        const price = parseFloat(card.dataset.price);
                        switch (selectedPriceRange) {
                            case '0-50':
                                if (price >= 50) show = false;
                                break;
                            case '50-100':
                                if (price < 50 || price >= 100) show = false;
                                break;
                            case '100-200':
                                if (price < 100 || price >= 200) show = false;
                                break;
                            case '200+':
                                if (price < 200) show = false;
                                break;
                        }
                    }
                    
                    card.style.display = show ? 'block' : 'none';
                });
                
                // Sort visible cards
                const visibleCards = cards.filter(card => card.style.display !== 'none');
                
                visibleCards.sort((a, b) => {
                    switch (selectedSort) {
                        case 'price-low':
                            return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
                        case 'price-high':
                            return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
                        case 'name':
                            return a.querySelector('.product-name').textContent.localeCompare(
                                b.querySelector('.product-name').textContent
                            );
                        case 'newest':
                        default:
                            return 0; // Keep original order
                    }
                });
                
                // Reorder in DOM
                visibleCards.forEach(card => {
                    productsGrid.appendChild(card);
                });
            }
            
            categoryFilter.addEventListener('change', filterProducts);
            priceFilter.addEventListener('change', filterProducts);
            sortFilter.addEventListener('change', filterProducts);
        });
        
        // Close promo banner
        document.querySelector('.promo-close').addEventListener('click', function() {
            document.querySelector('.promo-banner').style.display = 'none';
        });
        
        // Placeholder functions for cart and product view
        function addToCart(productId) {
            alert('Add to cart functionality - Product ID: ' + productId);
            // Here you would implement actual cart functionality
        }
        
        function viewProduct(productId) {
            alert('View product functionality - Product ID: ' + productId);
            // Here you would implement product detail view
        }
    </script>
</body>
</html>