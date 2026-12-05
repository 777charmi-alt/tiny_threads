<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Checkout | Tiny Threads</title>

<link rel="stylesheet" href="css/style.css">

<style>

.checkout-page {
    min-height: 75vh;
    padding: 50px 20px;
    background: #fffaf8;
}

.checkout-container {
    max-width: 1000px;
    margin: auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 45px;
    align-items: start;
}

.checkout-left {
    background: white;
    padding: 30px;
    border-radius: 18px;
    box-shadow: 0 8px 30px rgba(80, 30, 45, 0.08);
}

.checkout-left h2 {
    color: #6d2638;
    margin-top: 0;
    margin-bottom: 25px;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    margin-bottom: 7px;
    color: #333;
    font-weight: 600;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 13px 14px;
    border: 1px solid #ddd;
    border-radius: 9px;
    font-size: 15px;
    font-family: Arial, sans-serif;
    outline: none;
    box-sizing: border-box;
}

.form-group input:focus,
.form-group textarea:focus {
    border-color: #8b4055;
}

.form-group textarea {
    min-height: 110px;
    resize: vertical;
}

.checkout-btn {
    width: 100%;
    padding: 14px;
    background: #7b3045;
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

.checkout-btn:hover {
    background: #642437;
}

.checkout-btn:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}

.checkout-title {
    text-align: center;
    margin-bottom: 30px;
}

.checkout-title small {
    color: #a65369;
    letter-spacing: 3px;
    font-weight: bold;
}

.checkout-title h1 {
    margin: 8px 0 0;
    color: #30262a;
    font-size: 36px;
}

.checkout-info {
    background: #f8eef1;
    padding: 25px;
    border-radius: 18px;
}

.checkout-info h3 {
    margin-top: 0;
    color: #6d2638;
}

.checkout-info p {
    color: #666;
    line-height: 1.6;
}

@media (max-width: 700px) {

    .checkout-page {
        padding: 30px 15px;
    }

    .checkout-container {
        grid-template-columns: 1fr;
        gap: 25px;
    }

    .checkout-title h1 {
        font-size: 30px;
    }

}

</style>

</head>


<body>


<!-- HEADER -->

<?php include "includes/header.php"; ?>



<!-- CHECKOUT -->

<main class="checkout-page">

    <div class="checkout-title">

        <small>ALMOST THERE</small>

        <h1>Checkout</h1>

    </div>


    <div class="checkout-container">


        <!-- LEFT : FORM -->

        <div class="checkout-left">

            <h2>Delivery Details</h2>


            <form id="checkoutForm">


                <!-- NAME -->

                <div class="form-group">

                    <label for="customerName">
                        Full Name
                    </label>

                    <input
                        type="text"
                        id="customerName"
                        name="customerName"
                        placeholder="Enter your full name"
                        required
                    >

                </div>



                <!-- EMAIL -->

                <div class="form-group">

                    <label for="email">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                    >

                </div>



                <!-- ADDRESS -->

                <div class="form-group">

                    <label for="address">
                        Delivery Address
                    </label>

                    <textarea
                        id="address"
                        name="address"
                        placeholder="Enter your complete delivery address"
                        required
                    ></textarea>

                </div>



                <!-- PLACE ORDER -->

                <button
                    type="submit"
                    class="checkout-btn"
                    id="placeOrderBtn"
                >
                    Place Order
                </button>


            </form>

        </div>



        <!-- RIGHT : INFO -->

        <div class="checkout-info">

            <h3>🛍️ Tiny Threads</h3>

            <p>
                Thank you for shopping with Tiny Threads.
                Please enter your correct delivery details
                so we can process your order.
            </p>

            <p>
                Your order details will be securely saved
                in our database.
            </p>

            <p>
                🌼 Cute, comfortable and stylish essentials
                made especially for your little ones.
            </p>

        </div>


    </div>

</main>



<script>

/* ==========================================
   CHECKOUT ORDER SYSTEM
   ========================================== */


document
.getElementById("checkoutForm")
.addEventListener("submit", function(event) {

    event.preventDefault();


    /* ---------------------------------------
       GET CUSTOMER DETAILS
       --------------------------------------- */

    const customerName =
        document
        .getElementById("customerName")
        .value
        .trim();


    const email =
        document
        .getElementById("email")
        .value
        .trim();


    const address =
        document
        .getElementById("address")
        .value
        .trim();


    const button =
        document
        .getElementById("placeOrderBtn");


    /* ---------------------------------------
       VALIDATION
       --------------------------------------- */

    if (customerName === "") {

        alert("Please enter your full name.");

        return;
    }


    if (address === "") {

        alert("Please enter your delivery address.");

        return;
    }



    /* ---------------------------------------
       GET PRODUCT / CART
       --------------------------------------- */

    let cart = [];


    try {

        cart =
            JSON.parse(
                localStorage.getItem("tinyThreadsCart")
            ) || [];

    } catch (error) {

        cart = [];

    }



    /* ---------------------------------------
       CHECK ?product=ID
       --------------------------------------- */

    const urlParams =
        new URLSearchParams(
            window.location.search
        );


    const productId =
        urlParams.get("product");


    /*
     * If user clicked ORDER NOW,
     * order only that selected product.
     */

    if (productId) {

        const id =
            parseInt(productId);


        if (id > 0) {

            cart = [

                {
                    id: id,
                    quantity: 1
                }

            ];

        }

    }



    /* ---------------------------------------
       CART EMPTY CHECK
       --------------------------------------- */

    if (!Array.isArray(cart) || cart.length === 0) {

        alert(
            "Your cart is empty. Please select a product first."
        );

        return;

    }



    /* ---------------------------------------
       CREATE FORM DATA
       --------------------------------------- */

    const formData =
        new FormData();


    formData.append(
        "customerName",
        customerName
    );


    formData.append(
        "email",
        email
    );


    formData.append(
        "address",
        address
    );


    formData.append(
        "cart",
        JSON.stringify(cart)
    );



    /* ---------------------------------------
       DISABLE BUTTON
       --------------------------------------- */

    button.disabled = true;

    button.innerHTML =
        "Placing Order...";



    /* ---------------------------------------
       SEND TO PHP
       --------------------------------------- */

    fetch(
        "place_order.php",
        {
            method: "POST",
            body: formData
        }
    )

    .then(function(response) {

        return response.text();

    })

    .then(function(text) {

        console.log(
            "Server Response:",
            text
        );


        let data;


        try {

            data =
                JSON.parse(text);

        }

        catch (error) {

            console.error(
                "Invalid JSON:",
                text
            );


            alert(
                "Server returned an invalid response.\n\n" +
                "Please check place_order.php."
            );


            button.disabled = false;

            button.innerHTML =
                "Place Order";

            return;

        }



        /* -----------------------------------
           SUCCESS
           ----------------------------------- */

        if (data.success) {


            /*
             * Clear cart only after
             * successful database insertion.
             */

            localStorage.removeItem(
                "tinyThreadsCart"
            );


            alert(
                "Order placed successfully! 🎉\n\n" +
                "Order ID: " +
                data.order_id
            );


            /*
             * Go to customer orders page
             */

            window.location.href =
                "orders.php";

        }



        /* -----------------------------------
           ERROR
           ----------------------------------- */

        else {

            alert(
                "Order could not be placed ❌\n\n" +
                data.message
            );


            button.disabled = false;

            button.innerHTML =
                "Place Order";

        }

    })


    /* ---------------------------------------
       NETWORK / PHP ERROR
       --------------------------------------- */

    .catch(function(error) {

        console.error(
            "Fetch Error:",
            error
        );


        alert(
            "Something went wrong while placing the order. ❌\n\n" +
            "Please make sure Apache and MySQL are running."
        );


        button.disabled = false;

        button.innerHTML =
            "Place Order";

    });

});

</script>


</body>

</html>