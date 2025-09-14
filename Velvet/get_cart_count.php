<?php
session_start();
require_once __DIR__ . '/config/database.php';

header('Content-Type: application/json');

$session_id = session_id();

try {
    $stmt = $pdo->prepare("SELECT SUM(quantity) as total_count FROM cart WHERE session_id = ?");
    $stmt->execute([$session_id]);
    $result = $stmt->fetch();
    
    $count = $result['total_count'] ?? 0;
    
    echo json_encode(['count' => (int)$count]);
} catch (PDOException $e) {
    echo json_encode(['count' => 0]);
}
?>