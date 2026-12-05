<?php

session_start();

require_once __DIR__ . "/includes/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: orders.php");
    exit;
}

$userId = (int)$_SESSION['user_id'];
$orderId = (int)($_POST['order_id'] ?? 0);

if ($orderId <= 0) {
    header("Location: orders.php");
    exit;
}

$stmt = $conn->prepare("\n    UPDATE orders\n    SET status = 'Cancelled'\n    WHERE id = ?\n      AND user_id = ?\n      AND status = 'Order Placed'\n");

$stmt->bind_param("ii", $orderId, $userId);
$stmt->execute();
$stmt->close();

header("Location: orders.php");
exit;
?>
