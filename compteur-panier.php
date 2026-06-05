<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo '{"count":0}';
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT SUM(quantity) as total FROM cart WHERE user_id = ?");
$stmt->execute([$user_id]);
$result = $stmt->fetch();

echo '{"count":' . ($result['total'] ?? 0) . '}';
?>