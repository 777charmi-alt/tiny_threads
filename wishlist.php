<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Liked Products | Tiny Threads</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include "includes/header.php"; ?>
<main class="wishlist-page">
    <div class="section-heading">
        <p>YOUR FAVOURITES</p>
        <h1>Liked Products ♥</h1>
        <span>Products you saved for later.</span>
    </div>
    <div id="wishlistItems" class="product-grid liked-products-grid"></div>
</main>
<script src="js/script.js"></script>
</body>
</html>
