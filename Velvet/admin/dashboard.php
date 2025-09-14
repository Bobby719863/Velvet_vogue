<?php
session_start();
require_once __DIR__ . '/../db.php';

// Restrict access only to admin users
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

// Dashboard statistics
$stats = [];

// Total products
$stmt = $pdo->query("SELECT COUNT(*) as count FROM products");
$stats['products'] = $stmt->fetch()['count'];

// Total orders
$stmt = $pdo->query("SELECT COUNT(*) as count FROM orders");
$stats['orders'] = $stmt->fetch()['count'];

// Total customers (users where is_admin = 0)
$stmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE is_admin = 0");
$stats['customers'] = $stmt->fetch()['count'];

// Total revenue (only paid orders)
$stmt = $pdo->query("SELECT SUM(total_amount) as revenue FROM orders WHERE status = 'delivered'");
$stats['revenue'] = $stmt->fetch()['revenue'] ?? 0;

// Recent 5 orders with customer names
$stmt = $pdo->query("
    SELECT o.*, u.first_name, u.last_name 
    FROM orders o 
    LEFT JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC 
    LIMIT 5
");
$recent_orders = $stmt->fetchAll();

// Low stock products (stock < 10)
$stmt = $pdo->query("SELECT * FROM products WHERE stock < 10 ORDER BY stock ASC LIMIT 5");
$low_stock = $stmt->fetchAll();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Velvet Vogue</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                <li class="menu-item active">
                    <a href="dashboard.php">
                        <i class="bx bx-grid-alt"></i>
                        Dashboard
                    </a>
                </li>
                <li class="menu-item">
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
                <li class="menu-item">
                    <a href="analytics.php">
                        <i class="bx bx-bar-chart-alt-2"></i>
                        Analytics
                    </a>
                </li>
                <li class="menu-item">
                    <a href="settings.php">
                        <i class="bx bx-cog"></i>
                        Settings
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
                <h1>Dashboard Overview</h1>
                <div class="page-actions">
                    <span class="welcome-text">Welcome back, <?php echo htmlspecialchars($_SESSION['admin_username'], ENT_QUOTES, 'UTF-8'); ?>!</span>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon products">
                        <i class="bx bx-package"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo number_format($stats['products']); ?></h3>
                        <p>Total Products</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon orders">
                        <i class="bx bx-shopping-bag"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo number_format($stats['orders']); ?></h3>
                        <p>Total Orders</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon customers">
                        <i class="bx bx-user"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo number_format($stats['customers']); ?></h3>
                        <p>Total Customers</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon revenue">
                        <i class="bx bx-euro"></i>
                    </div>
                    <div class="stat-info">
                        <h3>€<?php echo number_format($stats['revenue'], 2); ?></h3>
                        <p>Total Revenue</p>
                    </div>
                </div>
            </div>

            <div class="dashboard-grid">
                <!-- Recent Orders -->
                <div class="dashboard-widget">
                    <div class="widget-header">
                        <h3>Recent Orders</h3>
                        <a href="orders.php" class="view-all">View All</a>
                    </div>
                    <div class="widget-content">
                        <div class="orders-list">
                            <?php foreach ($recent_orders as $order): ?>
                            <div class="order-item">
                                <div class="order-info">
                                    <strong>#<?php echo $order['order_number']; ?></strong>
                                    <span class="customer-name">
                                        <?php echo $order['first_name'] . ' ' . $order['last_name']; ?>
                                    </span>
                                </div>
                                <div class="order-details">
                                    <span class="order-amount">€<?php echo number_format($order['total_amount'], 2); ?></span>
                                    <span class="order-status status-<?php echo $order['status']; ?>">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Low Stock Alert -->
                <div class="dashboard-widget">
                    <div class="widget-header">
                        <h3>Low Stock Alert</h3>
                        <a href="products.php" class="view-all">View All</a>
                    </div>
                    <div class="widget-content">
                        <div class="stock-list">
                            <?php foreach ($low_stock as $product): ?>
                            <div class="stock-item">
                                <div class="product-info">
                                    <strong><?php echo $product['name']; ?></strong>
                                    <span class="product-category"><?php echo $product['category']; ?></span>
                                </div>
                                <div class="stock-count">
                                    <span class="stock-number <?php echo $product['stock_quantity'] < 5 ? 'critical' : 'low'; ?>">
                                        <?php echo $product['stock_quantity']; ?> left
                                    </span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <h3>Quick Actions</h3>
                <div class="action-buttons">
                    <a href="products.php?action=add" class="action-btn">
                        <i class="bx bx-plus"></i>
                        Add Product
                    </a>
                    <a href="orders.php" class="action-btn">
                        <i class="bx bx-list-ul"></i>
                        View Orders
                    </a>
                    <a href="customers.php" class="action-btn">
                        <i class="bx bx-user-plus"></i>
                        Manage Customers
                    </a>
                    <a href="analytics.php" class="action-btn">
                        <i class="bx bx-trending-up"></i>
                        View Analytics
                    </a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>