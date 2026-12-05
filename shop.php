<?php
session_start();

$category = $_GET['category'] ?? 'All';
$search = $_GET['search'] ?? '';

$products = [

    /* ================= CLOTHES ================= */

    [
        "id" => 1,
        "category" => "Clothes",
        "name" => "Pretty Baby Dress",
        "price" => 499,
        "image" => "images/clothes1.jpg"
    ],

    [
        "id" => 2,
        "category" => "Clothes",
        "name" => "Cute Baby Romper",
        "price" => 449,
        "image" => "images/clothes2.jpg"
    ],

    [
        "id" => 3,
        "category" => "Clothes",
        "name" => "Baby T-Shirt & Shorts",
        "price" => 599,
        "image" => "images/clothes3.jpg"
    ],

    [
        "id" => 4,
        "category" => "Clothes",
        "name" => "Little Boy Outfit",
        "price" => 549,
        "image" => "images/clothes4.jpg"
    ],

    [
        "id" => 5,
        "category" => "Clothes",
        "name" => "Baby Frock",
        "price" => 699,
        "image" => "images/clothes5.jpg"
    ],


    /* ================= DIAPERS ================= */

    [
        "id" => 6,
        "category" => "Diapers",
        "name" => "Newborn Diapers",
        "price" => 399,
        "image" => "images/diapers1.jpg"
    ],

    [
        "id" => 7,
        "category" => "Diapers",
        "name" => "Small Size Diapers",
        "price" => 449,
        "image" => "images/diapers2.jpg"
    ],

    [
        "id" => 8,
        "category" => "Diapers",
        "name" => "Medium Size Diapers",
        "price" => 499,
        "image" => "images/diapers3.jpg"
    ],

    [
        "id" => 9,
        "category" => "Diapers",
        "name" => "Large Size Diapers",
        "price" => 549,
        "image" => "images/diapers4.jpg"
    ],

    [
        "id" => 10,
        "category" => "Diapers",
        "name" => "XL Size Diapers",
        "price" => 599,
        "image" => "images/diapers5.jpg"
    ],


    /* ================= BOTTLES ================= */

    [
        "id" => 11,
        "category" => "Bottles",
        "name" => "Newborn Feeding Bottle",
        "price" => 249,
        "image" => "images/bottle1.jpg"
    ],

    [
        "id" => 12,
        "category" => "Bottles",
        "name" => "Anti-Colic Baby Bottle",
        "price" => 299,
        "image" => "images/bottle2.jpg"
    ],

    [
        "id" => 13,
        "category" => "Bottles",
        "name" => "Silicone Baby Bottle",
        "price" => 349,
        "image" => "images/bottle3.jpg"
    ],

    [
        "id" => 14,
        "category" => "Bottles",
        "name" => "Glass Baby Bottle",
        "price" => 399,
        "image" => "images/bottle4.jpg"
    ],

    [
        "id" => 15,
        "category" => "Bottles",
        "name" => "Baby Sipper Bottle",
        "price" => 299,
        "image" => "images/bottle5.jpg"
    ],


    /* ================= TOYS ================= */

    [
        "id" => 16,
        "category" => "Toys",
        "name" => "Soft Teddy Toy",
        "price" => 399,
        "image" => "images/toys1.jpg"
    ],

    [
        "id" => 17,
        "category" => "Toys",
        "name" => "Musical Baby Toy",
        "price" => 349,
        "image" => "images/toys2.jpg"
    ],

    [
        "id" => 18,
        "category" => "Toys",
        "name" => "Building Blocks",
        "price" => 499,
        "image" => "images/toys3.jpg"
    ],

    [
        "id" => 19,
        "category" => "Toys",
        "name" => "Educational Toy",
        "price" => 449,
        "image" => "images/toys4.jpg"
    ],

    [
        "id" => 20,
        "category" => "Toys",
        "name" => "Baby Rattle",
        "price" => 199,
        "image" => "images/toys5.jpg"
    ],


    /* ================= CYCLES ================= */

    [
        "id" => 21,
        "category" => "Cycles",
        "name" => "Baby Tricycle",
        "price" => 2499,
        "image" => "images/cycle1.jpg"
    ],

    [
        "id" => 22,
        "category" => "Cycles",
        "name" => "Kids Cycle",
        "price" => 2999,
        "image" => "images/cycle2.jpg"
    ],

    [
        "id" => 23,
        "category" => "Cycles",
        "name" => "Balance Bike",
        "price" => 1999,
        "image" => "images/cycle3.jpg"
    ],

    [
        "id" => 24,
        "category" => "Cycles",
        "name" => "Three Wheel Cycle",
        "price" => 2699,
        "image" => "images/cycle4.jpg"
    ],

    [
        "id" => 25,
        "category" => "Cycles",
        "name" => "Training Wheel Cycle",
        "price" => 3299,
        "image" => "images/cycle5.jpg"
    ],


    /* ================= ACCESSORIES ================= */

    [
        "id" => 26,
        "category" => "Accessories",
        "name" => "Baby Hair Accessories",
        "price" => 199,
        "image" => "images/accessories1.jpg"
    ],

    [
        "id" => 27,
        "category" => "Accessories",
        "name" => "Cute Baby Cap",
        "price" => 149,
        "image" => "images/accessories2.jpg"
    ],

    [
        "id" => 28,
        "category" => "Accessories",
        "name" => "Baby Socks Set",
        "price" => 179,
        "image" => "images/accessories3.jpg"
    ],

    [
        "id" => 29,
        "category" => "Accessories",
        "name" => "Cute Baby Bibs",
        "price" => 249,
        "image" => "images/accessories4.jpg"
    ],

    [
        "id" => 30,
        "category" => "Accessories",
        "name" => "Baby Carry Bag",
        "price" => 699,
        "image" => "images/accessories5.jpg"
    ],


    /* ================= FOOTWEAR ================= */

    [
        "id" => 31,
        "category" => "Footwear",
        "name" => "Baby Sandals",
        "price" => 299,
        "image" => "images/footwear1.jpg"
    ],

    [
        "id" => 32,
        "category" => "Footwear",
        "name" => "Girls Baby Shoes",
        "price" => 399,
        "image" => "images/footwear2.jpg"
    ],

    [
        "id" => 33,
        "category" => "Footwear",
        "name" => "Boys Baby Shoes",
        "price" => 399,
        "image" => "images/footwear3.jpg"
    ],

    [
        "id" => 34,
        "category" => "Footwear",
        "name" => "Baby Sneakers",
        "price" => 499,
        "image" => "images/footwear4.jpg"
    ],

    [
        "id" => 35,
        "category" => "Footwear",
        "name" => "Soft Baby Booties",
        "price" => 349,
        "image" => "images/footwear5.jpg"
    ]

];


/* ================= FILTER ================= */

$filteredProducts = [];

foreach ($products as $product) {

    $categoryMatch =
        ($category == 'All' ||
         strtolower($product['category']) == strtolower($category));

    $searchMatch =
        ($search == '' ||
         stripos($product['name'], $search) !== false ||
         stripos($product['category'], $search) !== false);

    if ($categoryMatch && $searchMatch) {

        $filteredProducts[] = $product;

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        <?php echo htmlspecialchars($search ?: $category); ?>
        | Tiny Threads
    </title>

    <link rel="stylesheet"
          href="css/style.css">

</head>

<body>


<?php include "includes/header.php"; ?>


<!-- ================= SHOP ================= -->

<main class="shop-page">


    <div class="shop-heading">

        <p>TINY THREADS COLLECTION</p>


        <h1>

            <?php

            if ($search != '') {

                echo "Search Results";

            } else {

                echo htmlspecialchars($category);

            }

            ?>

        </h1>


        <?php if ($search != ''): ?>

            <p>
                Showing results for:
                <strong>
                    "<?php echo htmlspecialchars($search); ?>"
                </strong>
            </p>

        <?php endif; ?>


        <a href="shop.php?category=All"
           class="view-all-btn">

            View All

        </a>

    </div>


    <!-- ================= PRODUCTS ================= -->

    <div class="product-grid">


        <?php if (count($filteredProducts) > 0): ?>


            <?php foreach ($filteredProducts as $product): ?>


                <div class="product-card"
                     onclick="openProduct(<?php echo $product['id']; ?>)">


                    <div class="product-image">

                        <img src="<?php echo $product['image']; ?>"
                             alt="<?php echo htmlspecialchars($product['name']); ?>">


                        <button
                            type="button"
                            class="wishlist-btn"
                            data-id="<?php echo $product['id']; ?>"
                            onclick="event.stopPropagation(); toggleWishlist(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', <?php echo $product['price']; ?>, '<?php echo addslashes($product['image']); ?>', event)">
                            ♡
                        </button>

                    </div>


                    <div class="product-info">


                        <p class="product-category">

                            <?php echo htmlspecialchars($product['category']); ?>

                        </p>


                        <h3>

                            <?php echo htmlspecialchars($product['name']); ?>

                        </h3>


                        <p class="price">

                            ₹<?php echo $product['price']; ?>

                        </p>


                        <button
                            onclick="event.stopPropagation();
                                     openProduct(<?php echo $product['id']; ?>)">

                            ORDER NOW

                        </button>


                    </div>


                </div>


            <?php endforeach; ?>


        <?php else: ?>


            <div class="empty-cart">

                <span>🔍</span>

                <h2>
                    No Products Found
                </h2>

                <p>
                    Sorry, we couldn't find
                    "<?php echo htmlspecialchars($search); ?>"
                </p>

                <a href="shop.php"
                   class="shop-now-btn">

                    VIEW ALL PRODUCTS

                </a>

            </div>


        <?php endif; ?>


    </div>

</main>





<script src="js/script.js"></script>

</body>

</html>