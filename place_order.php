<?php

session_start();

header("Content-Type: application/json");

require_once __DIR__ . "/includes/db.php";


// =====================================================
// ONLY POST REQUEST ALLOWED
// =====================================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    echo json_encode([
        "success" => false,
        "message" => "Invalid request method."
    ]);

    exit;
}


// =====================================================
// GET CUSTOMER DETAILS
// =====================================================

$customerName = trim($_POST["customerName"] ?? "");
$email = trim($_POST["email"] ?? "");
$address = trim($_POST["address"] ?? "");


// =====================================================
// GET CART DATA
// =====================================================

$cartJson = $_POST["cart"] ?? "";

if ($cartJson === "") {

    echo json_encode([
        "success" => false,
        "message" => "Cart data is missing."
    ]);

    exit;
}

$cart = json_decode($cartJson, true);


// =====================================================
// VALIDATION
// =====================================================

if ($customerName === "") {

    echo json_encode([
        "success" => false,
        "message" => "Please enter your name."
    ]);

    exit;
}

if ($address === "") {

    echo json_encode([
        "success" => false,
        "message" => "Please enter your address."
    ]);

    exit;
}

if (!is_array($cart) || count($cart) === 0) {

    echo json_encode([
        "success" => false,
        "message" => "Your cart is empty."
    ]);

    exit;
}


// =====================================================
// LOGIN REQUIRED
// =====================================================
if (!isset($_SESSION["user_id"])) {
    echo json_encode(["success" => false, "message" => "Please login before placing an order."]);
    exit;
}

$userId = (int)$_SESSION["user_id"];

// =====================================================
// START TRANSACTION
// =====================================================

$conn->begin_transaction();

try {

    // =================================================
    // CREATE / FIND CUSTOMER
    // =================================================

    if (!$userId) {

        // ---------------------------------------------
        // If email is provided, check existing customer
        // ---------------------------------------------

        if ($email !== "") {

            $findUser = $conn->prepare(
                "SELECT id
                 FROM users
                 WHERE email = ?
                 AND role = 'customer'
                 LIMIT 1"
            );

            $findUser->bind_param("s", $email);

            $findUser->execute();

            $result = $findUser->get_result();

            if ($result->num_rows > 0) {

                $existingUser = $result->fetch_assoc();

                $userId = (int)$existingUser["id"];

            } else {

                // -----------------------------------------
                // Create new customer
                // -----------------------------------------

                $randomPassword = password_hash(
                    bin2hex(random_bytes(8)),
                    PASSWORD_DEFAULT
                );

                $createUser = $conn->prepare(
                    "INSERT INTO users
                    (name, email, password, role)
                    VALUES (?, ?, ?, 'customer')"
                );

                $createUser->bind_param(
                    "sss",
                    $customerName,
                    $email,
                    $randomPassword
                );

                if (!$createUser->execute()) {

                    throw new Exception(
                        "Customer could not be registered."
                    );
                }

                $userId = $conn->insert_id;

                $createUser->close();
            }

            $findUser->close();

        } else {

            // -----------------------------------------
            // Email is empty
            // Create customer with NULL email
            // -----------------------------------------

            $randomPassword = password_hash(
                bin2hex(random_bytes(8)),
                PASSWORD_DEFAULT
            );

            $createUser = $conn->prepare(
                "INSERT INTO users
                (name, email, password, role)
                VALUES (?, NULL, ?, 'customer')"
            );

            $createUser->bind_param(
                "ss",
                $customerName,
                $randomPassword
            );

            if (!$createUser->execute()) {

                throw new Exception(
                    "Customer could not be registered."
                );
            }

            $userId = $conn->insert_id;

            $createUser->close();
        }
    }


    // Keep the customer linked to the current browser session.
    // This lets My Orders show the order immediately after checkout.
    $_SESSION["user_id"] = (int)$userId;

    if (!isset($_SESSION["user_name"])) {
        $_SESSION["user_name"] = $customerName;
    }

    if (!isset($_SESSION["user_email"])) {
        $_SESSION["user_email"] = $email;
    }


    // =================================================
    // GET REAL PRODUCT DATA
    // =================================================

    $productStmt = $conn->prepare(
        "SELECT id, name, price
         FROM products
         WHERE id = ?"
    );

    $cartProducts = [];

    $total = 0;


    foreach ($cart as $item) {

        $productId = intval($item["id"] ?? 0);

        $quantity = intval($item["quantity"] ?? 1);


        if ($productId <= 0 || $quantity <= 0) {

            throw new Exception(
                "Invalid product information."
            );
        }


        $productStmt->bind_param(
            "i",
            $productId
        );

        $productStmt->execute();

        $result = $productStmt->get_result();


        if ($result->num_rows === 0) {

            throw new Exception(
                "Product ID " . $productId . " was not found."
            );
        }


        $product = $result->fetch_assoc();


        $price = (float)$product["price"];

        $itemTotal = $price * $quantity;

        $total += $itemTotal;


        $cartProducts[] = [

            "id" => $productId,

            "name" => $product["name"],

            "price" => $price,

            "quantity" => $quantity

        ];
    }


    $productStmt->close();


    // =================================================
    // INSERT ORDER
    // =================================================

    $orderStmt = $conn->prepare(
        "INSERT INTO orders
        (user_id, customer_name, email, address, status, total)
        VALUES (?, ?, ?, ?, 'Order Placed', ?)"
    );


    $orderStmt->bind_param(
        "isssd",
        $userId,
        $customerName,
        $email,
        $address,
        $total
    );


    if (!$orderStmt->execute()) {

        throw new Exception(
            "Order could not be saved."
        );
    }


    $orderId = $conn->insert_id;


    $orderStmt->close();


    // =================================================
    // INSERT ORDER ITEMS
    // =================================================

    $itemStmt = $conn->prepare(
        "INSERT INTO order_items
        (order_id, product_id, product_name, price, quantity)
        VALUES (?, ?, ?, ?, ?)"
    );


    foreach ($cartProducts as $product) {

        $itemStmt->bind_param(
            "iisdi",
            $orderId,
            $product["id"],
            $product["name"],
            $product["price"],
            $product["quantity"]
        );


        if (!$itemStmt->execute()) {

            throw new Exception(
                "Order item could not be saved."
            );
        }
    }


    $itemStmt->close();


    // =================================================
    // COMMIT
    // =================================================

    $conn->commit();


    // =================================================
    // SUCCESS RESPONSE
    // =================================================

    echo json_encode([

        "success" => true,

        "message" => "Order placed successfully!",

        "order_id" => $orderId,

        "user_id" => $userId,

        "total" => $total

    ]);

    exit;


} catch (Exception $e) {

    // =================================================
    // ROLLBACK
    // =================================================

    $conn->rollback();


    echo json_encode([

        "success" => false,

        "message" => $e->getMessage()

    ]);

    exit;
}

?>