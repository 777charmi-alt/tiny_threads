<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Categories | Tiny Threads</title>

    <link rel="stylesheet" href="css/style.css">

    <style>

        .categories-page {
            min-height: 70vh;
            padding: 55px 25px;
            background: #fffaf8;
        }

        .categories-title {
            text-align: center;
            margin-bottom: 10px;
            color: #3b292b;
            font-size: 32px;
        }

        .categories-subtitle {
            text-align: center;
            color: #806f70;
            margin-bottom: 40px;
            font-size: 14px;
        }

        .categories-grid {
            max-width: 1100px;
            margin: 0 auto;

            display: grid;
            grid-template-columns: repeat(4, 1fr);

            gap: 35px;
        }

        .category-item {
            text-decoration: none;
            text-align: center;
            color: #3b292b;
        }

        .category-circle {
            width: 155px;
            height: 155px;

            margin: 0 auto 15px;

            border-radius: 50%;

            background: #ffffff;

            border: 3px solid #ead7d8;

            display: flex;
            align-items: center;
            justify-content: center;

            overflow: hidden;

            box-shadow: 0 7px 20px rgba(91, 42, 48, 0.10);

            transition: 0.25s ease;
        }

        .category-circle img {
            width: 100%;
            height: 100%;

            object-fit: cover;

            transition: 0.25s ease;
        }

        .category-item:hover .category-circle {
            border-color: #742b36;

            transform: translateY(-6px);

            box-shadow:
                0 12px 28px rgba(116, 43, 54, 0.18);
        }

        .category-item:hover .category-circle img {
            transform: scale(1.06);
        }

        .category-item:active .category-circle {
            transform: scale(0.95);
        }

        .category-name {
            font-size: 16px;
            font-weight: 700;
            color: #4a3537;
        }


        @media (max-width: 850px) {

            .categories-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 28px 15px;
            }

            .category-circle {
                width: 125px;
                height: 125px;
            }

        }


        @media (max-width: 600px) {

            .categories-page {
                padding: 40px 15px;
            }

            .categories-title {
                font-size: 27px;
            }

            .categories-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 28px 10px;
            }

            .category-circle {
                width: 130px;
                height: 130px;
            }

        }


        @media (max-width: 380px) {

            .category-circle {
                width: 115px;
                height: 115px;
            }

            .category-name {
                font-size: 14px;
            }

        }

    </style>

</head>

<body>


<?php include "includes/header.php"; ?>


<section class="categories-page">

    <h1 class="categories-title">
        Shop by Category
    </h1>

    <p class="categories-subtitle">
        Find everything your little one needs
    </p>


    <div class="categories-grid">


        <!-- CLOTHES -->

        <a
            href="shop.php?category=Clothes"
            class="category-item"
        >

            <div class="category-circle">

                <img
                    src="images/clothes.jpg"
                    alt="Clothes"
                >

            </div>

            <div class="category-name">
                Clothes
            </div>

        </a>


        <!-- DIAPERS -->

        <a
            href="shop.php?category=Diapers"
            class="category-item"
        >

            <div class="category-circle">

                <img
                    src="images/diapers.jpg"
                    alt="Diapers"
                >

            </div>

            <div class="category-name">
                Diapers
            </div>

        </a>


        <!-- BOTTLES -->

        <a
            href="shop.php?category=Bottles"
            class="category-item"
        >

            <div class="category-circle">

                <img
                    src="images/bottle.jpg"
                    alt="Bottles"
                >

            </div>

            <div class="category-name">
                Bottles
            </div>

        </a>


        <!-- TOYS -->

        <a
            href="shop.php?category=Toys"
            class="category-item"
        >

            <div class="category-circle">

                <img
                    src="images/toys.jpg"
                    alt="Toys"
                >

            </div>

            <div class="category-name">
                Toys
            </div>

        </a>


        <!-- CYCLES -->

        <a
            href="shop.php?category=Cycles"
            class="category-item"
        >

            <div class="category-circle">

                <img
                    src="images/cycle.jpg"
                    alt="Cycles"
                >

            </div>

            <div class="category-name">
                Cycles
            </div>

        </a>


        <!-- ACCESSORIES -->

        <a
            href="shop.php?category=Accessories"
            class="category-item"
        >

            <div class="category-circle">

                <img
                    src="images/accessories.jpg"
                    alt="Accessories"
                >

            </div>

            <div class="category-name">
                Accessories
            </div>

        </a>


        <!-- FOOTWEAR -->

        <a
            href="shop.php?category=Footwear"
            class="category-item"
        >

            <div class="category-circle">

                <img
                    src="images/footwear.jpg"
                    alt="Footwear"
                >

            </div>

            <div class="category-name">
                Footwear
            </div>

        </a>


    </div>

</section>


<?php include "includes/bottom-nav.php"; ?>


</body>

</html>