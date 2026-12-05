<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>My Cart | Tiny Threads</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<?php include "includes/header.php"; ?>


<main class="cart-page">

    <div class="section-heading">

        <p>YOUR SHOPPING BAG</p>

        <h1>My Cart 🛒</h1>

    </div>


    <div id="cartItems"></div>


    <div class="cart-summary">

        <h2>
            Total:
            ₹<span id="cartTotal">0</span>
        </h2>

        <a href="checkout.php"
           class="checkout-btn">

            PROCEED TO CHECKOUT

        </a>

    </div>

</main>





<script src="js/script.js"></script>

</body>
</html>