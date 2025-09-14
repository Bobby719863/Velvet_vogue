<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/csrf.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: products.php');
    exit;
}

// Verify CSRF token
if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
    $_SESSION['delete_error'] = 'Invalid security token. Please try again.';
    header('Location: products.php');
    exit;
}

// Get product ID
$product_id = isset($_POST['id']) ? intval($_POST['id']) : 0;

if ($product_id <= 0) {
    header('Location: products.php');
    exit;
}

try {
    // Check if product exists
    $stmt = $pdo->prepare("SELECT name FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();
    
    if (!$product) {
        $_SESSION['delete_error'] = 'Product not found.';
        header('Location: products.php');
        exit;
    }
    
    // Delete the product
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    
    // Redirect with success message
    $_SESSION['delete_success'] = 'Product "' . htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') . '" has been deleted successfully';
    header('Location: products.php');
    exit;
    
} catch (PDOException $e) {
    // Redirect with error message
    $_SESSION['delete_error'] = 'Failed to delete product. Please try again.';
    header('Location: products.php');
    exit;
}
?>