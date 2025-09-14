<?php
session_start();
require_once '../config/database.php';
require_once '../config/csrf.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Handle success/error messages
$delete_success = '';
$delete_error = '';
if (isset($_SESSION['delete_success'])) {
    $delete_success = $_SESSION['delete_success'];
    unset($_SESSION['delete_success']);
}
if (isset($_SESSION['delete_error'])) {
    $delete_error = $_SESSION['delete_error'];
    unset($_SESSION['delete_error']);
}

// Get all products
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management - Velvet Vogue</title>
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
                <h1>Product Management</h1>
                <div class="page-actions">
                    <a href="product_add.php" class="btn btn-primary">
                        <i class="bx bx-plus"></i>
                        Add Product
                    </a>
                </div>
            </div>

            <?php if ($delete_error): ?>
                <div class="error-message">
                    <i class="bx bx-error"></i>
                    <?php echo htmlspecialchars($delete_error, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($delete_success): ?>
                <div class="success-message">
                    <i class="bx bx-check"></i>
                    <?php echo htmlspecialchars($delete_success, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <div class="content-card">
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?php echo $product['id']; ?></td>
                                <td>
                                    <div class="product-info">
                                        <strong><?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                        <small><?php echo htmlspecialchars($product['subcategory'], ENT_QUOTES, 'UTF-8'); ?></small>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>€<?php echo number_format($product['price'], 2); ?></td>
                                <td>
                                    <span class="stock-count <?php echo $product['stock_quantity'] < 10 ? 'low' : ''; ?>">
                                        <?php echo $product['stock_quantity']; ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge status-<?php echo $product['status']; ?>">
                                        <?php echo ucfirst($product['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="product_edit.php?id=<?php echo $product['id']; ?>" class="btn-icon" title="Edit">
                                            <i class="bx bx-edit"></i>
                                        </a>
                                        <form method="POST" action="product_delete.php" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this product?')">
                                            <?php echo getCSRFField(); ?>
                                            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                            <button type="submit" class="btn-icon text-danger" title="Delete" style="border: none; background: none; cursor: pointer;">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>