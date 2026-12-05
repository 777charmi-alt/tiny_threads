<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Contact | Tiny Threads</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<?php include "includes/header.php"; ?>


<main class="contact-page">

    <div class="section-heading">

        <p>WE'RE HERE FOR YOU</p>

        <h1>Contact Us 💗</h1>

    </div>


    <div class="contact-container">

        <div class="contact-info">

            <div class="contact-box">

                <span>📧</span>

                <h3>Email</h3>

                <p>
                    support@tinythreads.com
                </p>

            </div>


            <div class="contact-box">

                <span>📱</span>

                <h3>Phone</h3>

                <p>
                    +91 98765 43210
                </p>

            </div>


            <div class="contact-box">

                <span>🕐</span>

                <h3>Support Hours</h3>

                <p>
                    Monday - Saturday<br>
                    10:00 AM - 6:00 PM
                </p>

            </div>

        </div>


        <form class="contact-form"
              onsubmit="sendMessage(event)">

            <label>Your Name</label>

            <input type="text"
                   required
                   placeholder="Enter your name">


            <label>Email</label>

            <input type="email"
                   required
                   placeholder="Enter your email">


            <label>Message</label>

            <textarea required
                      placeholder="Write your message..."></textarea>


            <button type="submit">
                SEND MESSAGE
            </button>

        </form>

    </div>

</main>





<script src="js/script.js"></script>

</body>
</html>