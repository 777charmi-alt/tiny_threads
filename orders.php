<?php

session_start();

require_once __DIR__ . "/includes/db.php";

/* =====================================================
   LOGIN / USER CHECK
   ===================================================== */

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=orders.php");
    exit;
}

$userId = (int)$_SESSION['user_id'];

/* =====================================================
   GET ONLY THIS USER'S ORDERS
   ===================================================== */

$stmt = $conn->prepare("\n    SELECT id, customer_name, email, address, status, total, created_at\n    FROM orders\n    WHERE user_id = ?\n    ORDER BY id DESC\n");

$stmt->bind_param("i", $userId);
$stmt->execute();
$ordersResult = $stmt->get_result();

?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>My Orders | Tiny Threads</title>

<link rel="stylesheet" href="css/style.css">

<style>

/* Small additions only for database-based My Orders */
.order-details {
    padding: 14px 0 4px;
    color: #756562;
    font-size: 13px;
    line-height: 1.7;
}

.order-details p {
    margin: 3px 0;
}

.order-products {
    border-top: 1px solid #eee1dd;
    margin-top: 8px;
}

.order-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding-top: 15px;
    margin-top: 8px;
    border-top: 1px solid #eee1dd;
}

.order-bottom strong {
    color: #513f3d;
    font-size: 16px;
}

@media (max-width: 600px) {
    .order-bottom {
        flex-direction: column;
        align-items: flex-start;
    }
}

</style>

</head>

<body>

<?php include "includes/header.php"; ?>


<main class="orders-page">

    <div class="section-heading">

        <p>YOUR SHOPPING HISTORY</p>

        <h1>My Orders 📦</h1>

    </div>


    <div id="ordersContainer">

        <?php if ($ordersResult->num_rows === 0): ?>

            <div class="empty-orders">

                <span>📦</span>

                <h2>No Orders Yet</h2>

                <p>
                    Your little one's shopping journey
                    starts here.
                </p>

                <a href="shop.php"
                   class="shop-now-btn">

                    START SHOPPING

                </a>

            </div>

        <?php else: ?>

            <?php while ($order = $ordersResult->fetch_assoc()): ?>

                <div class="order-card">

                    <div class="order-top">

                        <div>

                            <h3>
                                Order #<?php echo (int)$order['id']; ?>
                            </h3>

                            <p>
                                <?php
                                echo date(
                                    "d M Y, h:i A",
                                    strtotime($order['created_at'])
                                );
                                ?>
                            </p>

                        </div>

                        <span class="order-status">
                            <?php echo htmlspecialchars($order['status']); ?>
                        </span>

                    </div>


                    <div class="order-details">

                        <p>
                            <strong>Name:</strong>
                            <?php echo htmlspecialchars($order['customer_name']); ?>
                        </p>

                        <?php if ($order['email'] !== ''): ?>
                            <p>
                                <strong>Email:</strong>
                                <?php echo htmlspecialchars($order['email']); ?>
                            </p>
                        <?php endif; ?>

                        <p>
                            <strong>Address:</strong>
                            <?php echo nl2br(htmlspecialchars($order['address'])); ?>
                        </p>

                    </div>


                    <div class="order-products">

                        <?php
                        $orderId = (int)$order['id'];

                        $itemStmt = $conn->prepare("\n                            SELECT oi.product_id, oi.product_name, oi.price, oi.quantity, p.image\n                            FROM order_items oi\n                            LEFT JOIN products p ON oi.product_id = p.id\n                            WHERE oi.order_id = ?\n                        ");

                        $itemStmt->bind_param("i", $orderId);
                        $itemStmt->execute();
                        $itemsResult = $itemStmt->get_result();
                        ?>

                        <?php while ($item = $itemsResult->fetch_assoc()): ?>

                            <div class="order-product">

                                <?php if (!empty($item['image'])): ?>

                                    <img
                                        src="<?php echo htmlspecialchars($item['image']); ?>"
                                        alt="<?php echo htmlspecialchars($item['product_name']); ?>"
                                    >

                                <?php else: ?>

                                    <div style="width:65px;height:65px;display:flex;align-items:center;justify-content:center;background:#f6e8e3;border-radius:10px;">
                                        📦
                                    </div>

                                <?php endif; ?>

                                <div>

                                    <h4>
                                        <?php echo htmlspecialchars($item['product_name']); ?>
                                    </h4>

                                    <p>
                                        ₹<?php echo number_format((float)$item['price'], 2); ?>
                                        × <?php echo (int)$item['quantity']; ?>
                                    </p>

                                </div>

                            </div>

                        <?php endwhile; ?>

                        <?php $itemStmt->close(); ?>

                    </div>


                    <div class="order-bottom">

                        <strong>
                            Total: ₹<?php echo number_format((float)$order['total'], 2); ?>
                        </strong>

                        <?php if ($order['status'] === 'Order Placed'): ?>

                            <form
                                action="cancel_order.php"
                                method="POST"
                                onsubmit="return confirm('Are you sure you want to cancel this order?');"
                            >

                                <input
                                    type="hidden"
                                    name="order_id"
                                    value="<?php echo (int)$order['id']; ?>"
                                >

                                <button
                                    type="submit"
                                    class="cancel-order-btn"
                                >
                                    CANCEL ORDER
                                </button>

                            </form>

                        <?php endif; ?>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php endif; ?>

    </div>

</main>





<!-- IMPORTANT: Do not load script.js here.
     It contains the old localStorage orders display. -->

</body>
</html>
