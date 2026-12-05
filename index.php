<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tiny Threads | Small Threads, Big Style</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<?php include "includes/header.php"; ?>


<!-- ================= HERO ================= -->

<section class="hero">

    <img src="images/hero1.png" alt="Tiny Threads" class="hero-image">

    <div class="hero-overlay"></div>

    <div class="hero-content">

        <p class="small-title">
            WELCOME TO TINY THREADS
        </p>

        <h1>
            Small Threads,<br>
            <span>Big Style.</span>
        </h1>

        <p style="color: white;">
    Cute, comfortable and stylish essentials made especially
    for your little ones. 🌼
</p>

        <button class="shop-now-btn" onclick="scrollToProducts()">
            SHOP NOW
        </button>

    </div>

</section>


<!-- ================= CATEGORIES ================= -->

<section class="categories-section">

    <div class="section-heading">
        <p>EXPLORE</p>
        <h2>Shop for Your Little One</h2>
    </div>

    <div class="category-grid">

        <a href="shop.php?category=Clothes" class="category-card">
            <img src="images/clothes.jpg" alt="Clothes">
            <h3>Clothes</h3>
            <p>Girls • Boys • Rompers</p>
        </a>

        <a href="shop.php?category=Diapers" class="category-card">
            <img src="images/diapers.jpg" alt="Diapers">
            <h3>Diapers</h3>
            <p>Newborn • S • M • L • XL</p>
        </a>

        <a href="shop.php?category=Bottles" class="category-card">
            <img src="images/bottle.jpg" alt="Bottles">
            <h3>Bottles</h3>
            <p>Feeding • Sippers</p>
        </a>

        <a href="shop.php?category=Toys" class="category-card">
            <img src="images/toys.jpg" alt="Toys">
            <h3>Toys</h3>
            <p>Fun • Learning • Soft Toys</p>
        </a>

        <a href="shop.php?category=Cycles" class="category-card">
            <img src="images/cycle.jpg" alt="Cycles">
            <h3>Cycles</h3>
            <p>Tricycles • Kids Cycles</p>
        </a>

        <a href="shop.php?category=Accessories" class="category-card">
            <img src="images/accessories.jpg" alt="Accessories">
            <h3>Accessories</h3>
            <p>Caps • Socks • Bags</p>
        </a>

        <a href="shop.php?category=Footwear" class="category-card">
            <img src="images/footware.jpg" alt="footware">
            <h3>Footwear</h3>
            <p>Sandals • Shoes • Booties</p>
        </a>

    </div>

</section>


<!-- ================= PRODUCTS ================= -->

<section class="products-section" id="products">

    <div class="section-heading">
        <p>OUR PICKS</p>
        <h2>Little Favourites</h2>
    </div>

    <div class="product-grid">

        <div class="product-card"
             onclick="openProduct(1)">

            <div class="product-image">
                <img src="images/clothes.jpg" alt="Baby Dress">
                <span class="wishlist">♡</span>
            </div>

            <div class="product-info">
                <p class="product-category">Girls Clothing</p>
                <h3>Pretty Baby Dress</h3>
                <p class="price">₹499</p>

                <button onclick="event.stopPropagation(); openProduct(1)">
                    ORDER NOW
                </button>
            </div>

        </div>


        <div class="product-card"
             onclick="openProduct(11)">

            <div class="product-image">
                <img src="images/bottle.jpg" alt="Baby Bottle">
                <span class="wishlist">♡</span>
            </div>

            <div class="product-info">
                <p class="product-category">Baby Bottles</p>
                <h3>Premium Feeding Bottle</h3>
                <p class="price">₹299</p>

                <button onclick="event.stopPropagation(); openProduct(2)">
                    ORDER NOW
                </button>
            </div>

        </div>


        <div class="product-card"
             onclick="openProduct(16)">

            <div class="product-image">
                <img src="images/toys.jpg" alt="Baby Toy">
                <span class="wishlist">♡</span>
            </div>

            <div class="product-info">
                <p class="product-category">Toys</p>
                <h3>Soft Teddy Toy</h3>
                <p class="price">₹399</p>

                <button onclick="event.stopPropagation(); openProduct(3)">
                    ORDER NOW
                </button>
            </div>

        </div>


        <div class="product-card"
             onclick="openProduct(6)">

            <div class="product-image">
                <img src="images/diapers.jpg" alt="Baby Diapers">
                <span class="wishlist">♡</span>
            </div>

            <div class="product-info">
                <p class="product-category">Diapers</p>
                <h3>Baby Comfort Diapers</h3>
                <p class="price">₹599</p>

                <button onclick="event.stopPropagation(); openProduct(4)">
                    ORDER NOW
                </button>
            </div>

        </div>

    </div>

</section>


<!-- ================= PROMO ================= -->

<section class="promo-section">

    <div>
        <p>FOR YOUR LITTLE STARS ✨</p>

        <h2>
            Cute styles.<br>
            Happy little moments.
        </h2>

        <a href="shop.php" class="promo-btn">
            EXPLORE COLLECTION
        </a>
    </div>

</section>


<!-- ================= FEATURES ================= -->

<section class="features">

    <div class="feature">
        <span>🚚</span>
        <h3>Easy Delivery</h3>
        <p>Simple & convenient shopping</p>
    </div>

    <div class="feature">
        <span>💗</span>
        <h3>Made with Care</h3>
        <p>Products selected for little ones</p>
    </div>

    <div class="feature">
        <span>🔒</span>
        <h3>Safe Shopping</h3>
        <p>Simple & secure checkout</p>
    </div>

</section>


<!-- ================= FOOTER ================= -->

<footer>

    <div class="footer-logo">
        <img src="images/tiny_threads_logo.png" alt="Tiny Threads">
        <p>Small Threads, Big Style. 🌼</p>
    </div>

    <div class="footer-links">
        <a href="index.php">Home</a>
        <a href="contact.php">Contact</a>
        <a href="cart.php">Cart</a>
        <a href="orders.php">My Orders</a>
    </div>

    <p class="copyright">
        © 2026 Tiny Threads. All Rights Reserved.
    </p>

</footer>





<script src="js/script.js"></script>

</body>
</html>