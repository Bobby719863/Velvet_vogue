<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Get all customers with order count
$stmt = $pdo->query("
    SELECT c.*, COUNT(o.id) as order_count, 
           COALESCE(SUM(o.total_amount), 0) as total_spent
    FROM customers c 
    LEFT JOIN orders o ON c.id = o.customer_id 
    GROUP BY c.id
    ORDER BY c.created_at DESC
");
$customers = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Management - Velvet Vogue</title>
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
                <li class="menu-item active">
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
                <h1>Customer Management</h1>
                <div class="page-actions">
                    <input type="text" placeholder="Search customers..." class="search-input">
                </div>
            </div>

            <div class="content-card">
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Location</th>
                                <th>Orders</th>
                                <th>Total Spent</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($customers as $customer): ?>
                            <tr>
                                <td><?php echo $customer['id']; ?></td>
                                <td>
                                    <div class="customer-info">
                                        <strong><?php echo htmlspecialchars($customer['first_name'] . ' ' . $customer['last_name'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($customer['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($customer['phone'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <div class="location-info">
                                        <span><?php echo htmlspecialchars($customer['city'], ENT_QUOTES, 'UTF-8'); ?>, <?php echo htmlspecialchars($customer['country'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    </div>
                                </td>
                                <td><?php echo $customer['order_count']; ?></td>
                                <td>€<?php echo number_format($customer['total_spent'], 2); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="customer_details.php?id=<?php echo $customer['id']; ?>" class="btn-icon" title="View Profile">
                                            <i class="bx bx-show"></i>
                                        </a>
                                        <a href="customer_details.php?id=<?php echo $customer['id']; ?>" class="btn-icon" title="Edit">
                                            <i class="bx bx-edit"></i>
                                        </a>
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