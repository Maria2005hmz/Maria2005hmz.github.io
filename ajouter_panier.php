<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non connecté']);
    exit;
}

$user_id = $_SESSION['user_id'];
$product_name = $_POST['product_name'] ?? '';
$quantity = intval($_POST['quantity'] ?? 1);
$price = floatval($_POST['price'] ?? 0);

if (empty($product_name)) {
    echo json_encode(['success' => false, 'message' => 'Produit invalide']);
    exit;
}

$stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_name = ?");
$stmt->execute([$user_id, $product_name]);
$existing = $stmt->fetch();

if ($existing) {
    $new_quantity = $existing['quantity'] + $quantity;
    $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
    $stmt->execute([$new_quantity, $existing['id']]);
} else {
    $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_name, quantity, price) VALUES (?, ?, ?, ?)");
    $stmt->execute([$user_id, $product_name, $quantity, $price]);
}

echo json_encode(['success' => true, 'message' => 'Ajouté']);
?>