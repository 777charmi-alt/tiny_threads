<?php
session_start();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 1;

$products = [

    /* ================= CLOTHES ================= */

    1 => [
        "name" => "Pretty Baby Dress",
        "category" => "Clothes",
        "price" => 499,
        "image" => "images/clothes1.jpg",
        "description" => "Cute and comfortable dress for your little one."
    ],

    2 => [
        "name" => "Cute Baby Romper",
        "category" => "Clothes",
        "price" => 449,
        "image" => "images/clothes2.jpg",
        "description" => "Soft and comfortable romper perfect for everyday baby wear."
    ],

    3 => [
        "name" => "Baby T-Shirt & Shorts",
        "category" => "Clothes",
        "price" => 599,
        "image" => "images/clothes3.jpg",
        "description" => "Cute and stylish T-shirt with matching shorts for little ones."
    ],

    4 => [
        "name" => "Little Boy Outfit",
        "category" => "Clothes",
        "price" => 549,
        "image" => "images/clothes4.jpg",
        "description" => "Smart and comfortable outfit specially designed for little boys."
    ],

    5 => [
        "name" => "Baby Frock",
        "category" => "Clothes",
        "price" => 699,
        "image" => "images/clothes5.jpg",
        "description" => "Beautiful and comfortable frock for your little princess."
    ],


    /* ================= DIAPERS ================= */

    6 => [
        "name" => "Newborn Baby Diapers",
        "category" => "Diapers",
        "price" => 399,
        "image" => "images/diapers1.jpg",
        "description" => "Soft and gentle diapers specially made for newborn babies."
    ],

    7 => [
        "name" => "Small Baby Diapers",
        "category" => "Diapers",
        "price" => 449,
        "image" => "images/diapers2.jpg",
        "description" => "Comfortable diapers with soft protection for your baby."
    ],

    8 => [
        "name" => "Medium Baby Diapers",
        "category" => "Diapers",
        "price" => 499,
        "image" => "images/diapers3.jpg",
        "description" => "Absorbent and comfortable diapers for active little ones."
    ],

    9 => [
        "name" => "Large Baby Diapers",
        "category" => "Diapers",
        "price" => 549,
        "image" => "images/diapers4.jpg",
        "description" => "Extra comfortable diapers for growing babies."
    ],

    10 => [
        "name" => "XL Baby Diapers",
        "category" => "Diapers",
        "price" => 599,
        "image" => "images/diapers5.jpg",
        "description" => "Soft and secure diapers for bigger babies."
    ],


    /* ================= BOTTLES ================= */

    11 => [
        "name" => "Newborn Feeding Bottle",
        "category" => "Bottles",
        "price" => 299,
        "image" => "images/bottle1.jpg",
        "description" => "Comfortable feeding bottle designed especially for newborns."
    ],

    12 => [
        "name" => "Anti-Colic Baby Bottle",
        "category" => "Bottles",
        "price" => 349,
        "image" => "images/bottle2.jpg",
        "description" => "Baby-friendly bottle designed for comfortable feeding."
    ],

    13 => [
        "name" => "Silicone Baby Bottle",
        "category" => "Bottles",
        "price" => 399,
        "image" => "images/bottle3.jpg",
        "description" => "Soft silicone feeding bottle for everyday use."
    ],

    14 => [
        "name" => "Glass Baby Bottle",
        "category" => "Bottles",
        "price" => 449,
        "image" => "images/bottle4.jpg",
        "description" => "Simple and comfortable glass bottle for babies."
    ],

    15 => [
        "name" => "Baby Sipper Bottle",
        "category" => "Bottles",
        "price" => 329,
        "image" => "images/bottle5.jpg",
        "description" => "Cute sipper bottle for growing little ones."
    ],


    /* ================= TOYS ================= */

    16 => [
        "name" => "Soft Teddy",
        "category" => "Toys",
        "price" => 399,
        "image" => "images/toys1.jpg",
        "description" => "Soft and adorable teddy toy for little ones."
    ],

    17 => [
        "name" => "Musical Baby Toy",
        "category" => "Toys",
        "price" => 449,
        "image" => "images/toys2.jpg",
        "description" => "Fun musical toy to keep your little one entertained."
    ],

    18 => [
        "name" => "Building Blocks",
        "category" => "Toys",
        "price" => 499,
        "image" => "images/toys3.jpg",
        "description" => "Colourful building blocks for creative play."
    ],

    19 => [
        "name" => "Educational Baby Toy",
        "category" => "Toys",
        "price" => 549,
        "image" => "images/toys4.jpg",
        "description" => "Fun educational toy for learning through play."
    ],

    20 => [
        "name" => "Baby Rattle",
        "category" => "Toys",
        "price" => 199,
        "image" => "images/toys5.jpg",
        "description" => "Cute and colourful rattle made for little hands."
    ],


    /* ================= CYCLES ================= */

    21 => [
        "name" => "Baby Tricycle",
        "category" => "Cycles",
        "price" => 2499,
        "image" => "images/cycle1.jpg",
        "description" => "Fun and comfortable tricycle for little riders."
    ],

    22 => [
        "name" => "Kids Cycle",
        "category" => "Cycles",
        "price" => 2999,
        "image" => "images/cycle2.jpg",
        "description" => "Colourful cycle designed for growing kids."
    ],

    23 => [
        "name" => "Balance Bike",
        "category" => "Cycles",
        "price" => 2199,
        "image" => "images/cycle3.jpg",
        "description" => "Easy balance bike for little beginners."
    ],

    24 => [
        "name" => "Three Wheel Cycle",
        "category" => "Cycles",
        "price" => 2699,
        "image" => "images/cycle4.jpg",
        "description" => "Stable three-wheel cycle for young children."
    ],

    25 => [
        "name" => "Training Wheel Cycle",
        "category" => "Cycles",
        "price" => 3299,
        "image" => "images/cycle5.jpg",
        "description" => "Comfortable cycle with training wheels for beginners."
    ],


    /* ================= ACCESSORIES ================= */

    26 => [
        "name" => "Baby Hair Accessories",
        "category" => "Accessories",
        "price" => 199,
        "image" => "images/accessories1.jpg",
        "description" => "Cute and colourful hair accessories for little ones."
    ],

    27 => [
        "name" => "Cute Baby Cap",
        "category" => "Accessories",
        "price" => 249,
        "image" => "images/accessories2.jpg",
        "description" => "Soft and comfortable cap for your little one."
    ],

    28 => [
        "name" => "Baby Socks Set",
        "category" => "Accessories",
        "price" => 299,
        "image" => "images/accessories3.jpg",
        "description" => "Soft socks set to keep tiny feet comfortable."
    ],

    29 => [
        "name" => "Cute Baby Bibs",
        "category" => "Accessories",
        "price" => 249,
        "image" => "images/accessories4.jpg",
        "description" => "Cute and useful bibs for everyday baby care."
    ],

    30 => [
        "name" => "Baby Carry Bag",
        "category" => "Accessories",
        "price" => 699,
        "image" => "images/accessories5.jpg",
        "description" => "Cute and spacious carry bag for baby essentials."
    ],


    /* ================= FOOTWEAR ================= */

    31 => [
        "name" => "Baby Sandals",
        "category" => "Footwear",
        "price" => 399,
        "image" => "images/footwear1.jpg",
        "description" => "Cute and comfortable sandals for tiny feet."
    ],

    32 => [
        "name" => "Girls Baby Shoes",
        "category" => "Footwear",
        "price" => 499,
        "image" => "images/footwear2.jpg",
        "description" => "Pretty and comfortable shoes for little girls."
    ],

    33 => [
        "name" => "Boys Baby Shoes",
        "category" => "Footwear",
        "price" => 499,
        "image" => "images/footwear3.jpg",
        "description" => "Smart and comfortable shoes for little boys."
    ],

    34 => [
        "name" => "Baby Sneakers",
        "category" => "Footwear",
        "price" => 599,
        "image" => "images/footwear4.jpg",
        "description" => "Stylish sneakers designed for tiny little steps."
    ],

    35 => [
        "name" => "Soft Baby Booties",
        "category" => "Footwear",
        "price" => 349,
        "image" => "images/footwear5.jpg",
        "description" => "Soft and warm booties for your little one's feet."
    ]

];


$product = $products[$id] ?? $products[1];

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>
<?php echo htmlspecialchars($product['name']); ?> | Tiny Threads
</title>

<link rel="stylesheet" href="css/style.css">

</head>


<body>


<?php include "includes/header.php"; ?>



<!-- ================= PRODUCT DETAIL ================= -->

<main class="product-detail-page">


    <div class="product-detail">


        <!-- PRODUCT IMAGE -->

        <div class="detail-image">

            <img
                src="<?php echo htmlspecialchars($product['image']); ?>"
                alt="<?php echo htmlspecialchars($product['name']); ?>"
            >

            <button
                type="button"
                class="wishlist-btn detail-wishlist-btn"
                data-id="<?php echo $id; ?>"
                onclick="toggleWishlist(<?php echo $id; ?>, '<?php echo addslashes($product['name']); ?>', <?php echo $product['price']; ?>, '<?php echo addslashes($product['image']); ?>', event)">
                ♡
            </button>

        </div>



        <!-- PRODUCT INFORMATION -->

        <div class="detail-info">


            <p class="product-category">

                <?php echo htmlspecialchars($product['category']); ?>

            </p>


            <h1>

                <?php echo htmlspecialchars($product['name']); ?>

            </h1>


            <h2 class="detail-price">

                ₹<?php echo $product['price']; ?>

            </h2>


            <p class="detail-description">

                <?php echo htmlspecialchars($product['description']); ?>

            </p>



            <!-- CLOTHES OPTIONS -->

            <?php if ($product['category'] == "Clothes"): ?>


                <label>
                    Choose For
                </label>


                <div class="option-buttons">

                    <button
                        type="button"
                        onclick="selectOption(this)"
                    >
                        👧 Girls
                    </button>

                    <button
                        type="button"
                        onclick="selectOption(this)"
                    >
                        👦 Boys
                    </button>

                </div>


                <label>
                    Choose Size
                </label>


                <select id="size">

                    <option value="">
                        Select Size
                    </option>

                    <option>
                        0-3 Months
                    </option>

                    <option>
                        3-6 Months
                    </option>

                    <option>
                        6-12 Months
                    </option>

                    <option>
                        1-2 Years
                    </option>

                    <option>
                        2-3 Years
                    </option>

                </select>


            <?php endif; ?>



            <!-- QUANTITY -->

            <label>
                Quantity
            </label>


            <div class="quantity-box">

                <button
                    type="button"
                    onclick="changeQuantity(-1)"
                >
                    −
                </button>


                <span id="quantity">
                    1
                </span>


                <button
                    type="button"
                    onclick="changeQuantity(1)"
                >
                    +
                </button>

            </div>



            <!-- BUTTONS -->

            <div class="detail-buttons">


                <button
                    class="add-cart-btn"
                    onclick="addToCart(
                        <?php echo $id; ?>,
                        '<?php echo addslashes($product['name']); ?>',
                        <?php echo $product['price']; ?>,
                        '<?php echo $product['image']; ?>'
                    )"
                >

                    ADD TO CART

                </button>


                <button
                    class="order-now-detail"
                    onclick="buyNow(<?php echo $id; ?>)"
                >

                    ORDER NOW

                </button>


            </div>


        </div>


    </div>



    <!-- ================= RELATED PRODUCTS ================= -->

    <section class="related-products">


        <div class="section-heading">

            <p>
                YOU MAY ALSO LIKE
            </p>

            <h2>
                Related Products
            </h2>

        </div>



        <div class="product-grid">


            <?php

            $related = [];

            foreach ($products as $relatedId => $relatedProduct) {

                if (
                    $relatedId != $id &&
                    $relatedProduct['category'] == $product['category']
                ) {

                    $related[] = [
                        "id" => $relatedId,
                        "product" => $relatedProduct
                    ];

                }

                if (count($related) >= 4) {
                    break;
                }

            }

            ?>


            <?php foreach ($related as $item): ?>

                <div
                    class="product-card"
                    onclick="openProduct(<?php echo $item['id']; ?>)"
                >


                    <div class="product-image">

                        <img
                            src="<?php echo htmlspecialchars($item['product']['image']); ?>"
                            alt="<?php echo htmlspecialchars($item['product']['name']); ?>"
                        >

                        <button
                            type="button"
                            class="wishlist-btn"
                            data-id="<?php echo $item['id']; ?>"
                            onclick="event.stopPropagation(); toggleWishlist(<?php echo $item['id']; ?>, '<?php echo addslashes($item['product']['name']); ?>', <?php echo $item['product']['price']; ?>, '<?php echo addslashes($item['product']['image']); ?>', event)">
                            ♡
                        </button>

                    </div>


                    <div class="product-info">

                        <p class="product-category">

                            <?php echo htmlspecialchars($item['product']['category']); ?>

                        </p>


                        <h3>

                            <?php echo htmlspecialchars($item['product']['name']); ?>

                        </h3>


                        <div class="product-bottom">

                            <strong>

                                ₹<?php echo $item['product']['price']; ?>

                            </strong>


                            <button
                                class="order-btn"
                                onclick="
                                    event.stopPropagation();
                                    buyNow(<?php echo $item['id']; ?>)
                                "
                            >

                                ORDER NOW

                            </button>

                        </div>

                    </div>


                </div>

            <?php endforeach; ?>


        </div>


    </section>


</main>







<script src="js/script.js"></script>

</body>

</html>