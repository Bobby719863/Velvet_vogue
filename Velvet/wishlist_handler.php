<?php
session_start();
require_once __DIR__ . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    $session_id = session_id();
    
    if ($action == 'remove' && isset($_POST['wishlist_id'])) {
        $wishlist_id = intval($_POST['wishlist_id']);
        
        try {
            $stmt = $pdo->prepare("DELETE FROM wishlist WHERE id = ? AND session_id = ?");
            $stmt->execute([$wishlist_id, $session_id]);
            
            header('Location: wishlist.php?removed=1');
            exit;
        } catch (PDOException $e) {
            header('Location: wishlist.php?error=1');
            exit;
        }
    }
    
    if ($action == 'add' && isset($_POST['product_id'])) {
        $product_id = intval($_POST['product_id']);
        
        try {
            // Check if already in wishlist
            $stmt = $pdo->prepare("SELECT id FROM wishlist WHERE session_id = ? AND product_id = ?");
            $stmt->execute([$session_id, $product_id]);
            
            if (!$stmt->fetch()) {
                $stmt = $pdo->prepare("INSERT INTO wishlist (session_id, product_id) VALUES (?, ?)");
                $stmt->execute([$session_id, $product_id]);
            }
            
            header('Location: wishlist.php?added=1');
            exit;
        } catch (PDOException $e) {
            header('Location: wishlist.php?error=1');
            exit;
        }
    }
}

header('Location: wishlist.php');
exit;
?>