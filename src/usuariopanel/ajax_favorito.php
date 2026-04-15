<?php
/**
 * AJAX: Toggle favorito de un producto
 */
require_once __DIR__ . '/../config/database.php';
requireAuth();
header('Content-Type: application/json');

$pdo = getDBConnection();
$userId = $_SESSION['user_id'];
$productId = intval($_POST['product_id'] ?? 0);

if (!$productId) { echo json_encode(['success' => false]); exit; }

// Verificar si ya existe
$stmt = $pdo->prepare("SELECT id FROM favorites WHERE user_id = ? AND product_id = ?");
$stmt->execute([$userId, $productId]);
$existing = $stmt->fetch();

if ($existing) {
    $pdo->prepare("DELETE FROM favorites WHERE user_id = ? AND product_id = ?")->execute([$userId, $productId]);
    echo json_encode(['success' => true, 'action' => 'removed']);
} else {
    // Verificar que el producto existe
    $check = $pdo->prepare("SELECT id FROM products WHERE id = ?");
    $check->execute([$productId]);
    if ($check->fetch()) {
        $pdo->prepare("INSERT INTO favorites (user_id, product_id) VALUES (?, ?)")->execute([$userId, $productId]);
        echo json_encode(['success' => true, 'action' => 'added']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Producto no encontrado']);
    }
}
