<?php
session_start();
require_once __DIR__ . '/config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    $session_id = session_id();
    
    try {
        switch ($action) {
            case 'add':
                $product_id = intval($_POST['product_id']);
                $quantity = intval($_POST['quantity'] ?? 1);
                $size = $_POST['size'] ?? null;
                $color = $_POST['color'] ?? null;
                
                // Check if item already exists in cart (handle NULL values properly)
                $stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE session_id = ? AND product_id = ? AND COALESCE(size, '') = COALESCE(?, '') AND COALESCE(color, '') = COALESCE(?, '')");
                $stmt->execute([$session_id, $product_id, $size ?? '', $color ?? '']);
                $existing = $stmt->fetch();
                
                if ($existing) {
                    // Update quantity
                    $new_quantity = $existing['quantity'] + $quantity;
                    $stmt = $pdo->prepare("UPDATE cart SET quantity = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
                    $stmt->execute([$new_quantity, $existing['id']]);
                } else {
                    // Insert new item
                    $stmt = $pdo->prepare("INSERT INTO cart (session_id, product_id, quantity, size, color) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$session_id, $product_id, $quantity, $size, $color]);
                }
                
                echo json_encode(['success' => true, 'message' => 'Item added to cart']);
                break;
                
            case 'update':
                $cart_id = intval($_POST['cart_id']);
                $quantity = intval($_POST['quantity']);
                
                if ($quantity > 0) {
                    $stmt = $pdo->prepare("UPDATE cart SET quantity = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ? AND session_id = ?");
                    $stmt->execute([$quantity, $cart_id, $session_id]);
                    echo json_encode(['success' => true, 'message' => 'Quantity updated']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Invalid quantity']);
                }
                break;
                
            case 'remove':
                $cart_id = intval($_POST['cart_id']);
                
                $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND session_id = ?");
                $stmt->execute([$cart_id, $session_id]);
                
                header('Location: cart.php?removed=1');
                exit;
                
            case 'clear':
                $stmt = $pdo->prepare("DELETE FROM cart WHERE session_id = ?");
                $stmt->execute([$session_id]);
                
                header('Location: cart.php?cleared=1');
                exit;
                
            case 'move_to_wishlist':
                $cart_id = intval($_POST['cart_id']);
                $product_id = intval($_POST['product_id']);
                
                // Start transaction
                $pdo->beginTransaction();
                
                // Add to wishlist
                $stmt = $pdo->prepare("INSERT INTO wishlist (session_id, product_id) SELECT ?, ? WHERE NOT EXISTS (SELECT 1 FROM wishlist WHERE session_id = ? AND product_id = ?)");
                $stmt->execute([$session_id, $product_id, $session_id, $product_id]);
                
                // Remove from cart
                $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND session_id = ?");
                $stmt->execute([$cart_id, $session_id]);
                
                $pdo->commit();
                
                echo json_encode(['success' => true, 'message' => 'Item moved to wishlist']);
                break;
                
            default:
                echo json_encode(['success' => false, 'message' => 'Invalid action']);
        }
        
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>