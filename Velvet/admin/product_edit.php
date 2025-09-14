<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/csrf.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';
$product = null;

// Get product ID
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($product_id <= 0) {
    header('Location: products.php');
    exit;
}

// Get product data
try {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();
    
    if (!$product) {
        header('Location: products.php');
        exit;
    }
} catch (PDOException $e) {
    $error = 'Database error: ' . $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $error = 'Invalid security token. Please try again.';
    } else {
        $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $category = trim($_POST['category']);
    $subcategory = trim($_POST['subcategory']);
    $sizes = trim($_POST['sizes']);
    $colors = trim($_POST['colors']);
    $stock_quantity = intval($_POST['stock_quantity']);
    $image_url = trim($_POST['image_url']);
    $status = $_POST['status'];
    
    // Validation
    if (empty($name) || empty($price) || empty($category)) {
        $error = 'Name, price, and category are required fields';
    } elseif ($price <= 0) {
        $error = 'Price must be greater than 0';
    } elseif ($stock_quantity < 0) {
        $error = 'Stock quantity cannot be negative';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, price = ?, category = ?, subcategory = ?, sizes = ?, colors = ?, stock_quantity = ?, image_url = ?, status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
            
            if ($stmt->execute([$name, $description, $price, $category, $subcategory, $sizes, $colors, $stock_quantity, $image_url, $status, $product_id])) {
                $success = 'Product updated successfully!';
                // Refresh product data
                $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
                $stmt->execute([$product_id]);
                $product = $stmt->fetch();
                header('refresh:2;url=products.php');
            } else {
                $error = 'Failed to update product. Please try again.';
            }
        } catch (PDOException $e) {
            $error = 'Failed to update product. Please try again.';
        }
    }
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - Velvet Vogue</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <h2 class="brand-name">Velvet Vogue</h2>
                <p class="admin-subtitle">Admin Panel</p>
            </div>
            
            <ul class="sidebar-menu">
                <li class="menu-item">
                    <a href="dashboard.php">
                        <i class="bx bx-grid-alt"></i>
                        Dashboard
                    </a>
                </li>
                <li class="menu-item active">
                    <a href="products.php">
                        <i class="bx bx-package"></i>
                        Products
                    </a>
                </li>
                <li class="menu-item">
                    <a href="orders.php">
                        <i class="bx bx-shopping-bag"></i>
                        Orders
                    </a>
                </li>
                <li class="menu-item">
                    <a href="customers.php">
                        <i class="bx bx-user"></i>
                        Customers
                    </a>
                </li>
            </ul>
            
            <div class="sidebar-footer">
                <div class="admin-info">
                    <i class="bx bx-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['admin_username'], ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
                <a href="logout.php" class="logout-btn">
                    <i class="bx bx-log-out"></i>
                    Logout
                </a>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <h1>Edit Product</h1>
                <div class="page-actions">
                    <a href="products.php" class="btn btn-secondary">
                        <i class="bx bx-arrow-back"></i>
                        Back to Products
                    </a>
                </div>
            </div>

            <?php if ($error): ?>
                <div class="error-message">
                    <i class="bx bx-error"></i>
                    <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="success-message">
                    <i class="bx bx-check"></i>
                    <?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <?php if ($product): ?>
            <div class="content-card">
                <form method="POST" class="admin-form">
                    <?php echo getCSRFField(); ?>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="name">Product Name *</label>
                            <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="price">Price *</label>
                            <input type="number" id="price" name="price" step="0.01" min="0" required value="<?php echo htmlspecialchars($product['price'], ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="category">Category *</label>
                            <select id="category" name="category" required>
                                <option value="">Select Category</option>
                                <option value="Women" <?php echo ($product['category'] == 'Women') ? 'selected' : ''; ?>>Women</option>
                                <option value="Men" <?php echo ($product['category'] == 'Men') ? 'selected' : ''; ?>>Men</option>
                                <option value="Accessories" <?php echo ($product['category'] == 'Accessories') ? 'selected' : ''; ?>>Accessories</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="subcategory">Subcategory</label>
                            <input type="text" id="subcategory" name="subcategory" value="<?php echo htmlspecialchars($product['subcategory'], ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="stock_quantity">Stock Quantity</label>
                            <input type="number" id="stock_quantity" name="stock_quantity" min="0" value="<?php echo htmlspecialchars($product['stock_quantity'], ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select id="status" name="status">
                                <option value="active" <?php echo ($product['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo ($product['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="sizes">Available Sizes (comma-separated)</label>
                        <input type="text" id="sizes" name="sizes" placeholder="XS,S,M,L,XL" value="<?php echo htmlspecialchars($product['sizes'], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="colors">Available Colors (comma-separated)</label>
                        <input type="text" id="colors" name="colors" placeholder="Black,White,Blue" value="<?php echo htmlspecialchars($product['colors'], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="image_url">Image URL</label>
                        <input type="url" id="image_url" name="image_url" value="<?php echo htmlspecialchars($product['image_url'], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-check"></i>
                            Update Product
                        </button>
                        <a href="products.php" class="btn btn-secondary">
                            <i class="bx bx-x"></i>
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>