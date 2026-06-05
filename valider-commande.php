<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non connecté']);
    exit;
}

$user_id = $_SESSION['user_id'];
$data = json_decode(file_get_contents('php://input'), true);
$total = $data['total'] ?? 0;

// Récupérer le panier
$stmt = $pdo->prepare("SELECT * FROM cart WHERE user_id = ?");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();

if (empty($cart_items)) {
    echo json_encode(['success' => false, 'message' => 'Panier vide']);
    exit;
}

// Créer la commande dans orders
$stmt = $pdo->prepare("INSERT INTO orders (user_id, total, status) VALUES (?, ?, 'en_attente')");
$stmt->execute([$user_id, $total]);
$order_id = $pdo->lastInsertId();

// Ajouter les détails dans order_items
foreach ($cart_items as $item) {
    $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_name, quantity, price) VALUES (?, ?, ?, ?)");
    $stmt->execute([$order_id, $item['product_name'], $item['quantity'], $item['price']]);
}

// Vider le panier
$stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
$stmt->execute([$user_id]);

echo json_encode(['success' => true, 'order_id' => $order_id]);
?>