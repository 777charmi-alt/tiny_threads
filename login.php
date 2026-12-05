<?php

session_start();

require_once "includes/db.php";

/* =========================================================
   ALREADY LOGGED IN
   ========================================================= */

if (isset($_SESSION['user_id'])) {

    if (($_SESSION['role'] ?? '') === 'admin') {
        header("Location: admin/dashboard.php");
        exit;
    } else {
        header("Location: index.php");
        exit;
    }
}


/* =========================================================
   VARIABLES
   ========================================================= */

$loginError = "";
$registerError = "";
$registerSuccess = "";

$showRegister = false;


/* =========================================================
   LOGIN
   ========================================================= */

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["login"])) {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {

        $loginError = "Please enter email and password.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $loginError = "Please enter a valid email address.";

    } else {

        $stmt = $conn->prepare(
            "SELECT id, name, email, password, role
             FROM users
             WHERE email = ?
             LIMIT 1"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();

            $validPassword = false;

            /* New password_hash() passwords */
            if (password_verify($password, $user["password"])) {
                $validPassword = true;
            }

            /* Old SHA-256 password support */
            if (
                !$validPassword &&
                hash("sha256", $password) === $user["password"]
            ) {
                $validPassword = true;
            }


            if ($validPassword) {

                session_regenerate_id(true);

                $_SESSION["user_id"] = (int)$user["id"];
                $_SESSION["user_name"] = $user["name"];
                $_SESSION["user_email"] = $user["email"];
                $_SESSION["role"] = $user["role"];


                if ($user["role"] === "admin") {

                    header("Location: admin/dashboard.php");
                    exit;

                } else {

                    header("Location: index.php");
                    exit;

                }

            } else {

                $loginError = "Invalid email or password.";

            }

        } else {

            $loginError = "Invalid email or password.";

        }

        $stmt->close();
    }
}


/* =========================================================
   CREATE ACCOUNT
   ========================================================= */

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["register"])) {

    $showRegister = true;

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["register_email"] ?? "");
    $password = $_POST["register_password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";


    if ($name === "" || $email === "" || $password === "") {

        $registerError = "Please fill all required fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $registerError = "Please enter a valid email address.";

    } elseif (strlen($password) < 6) {

        $registerError = "Password must contain at least 6 characters.";

    } elseif ($password !== $confirmPassword) {

        $registerError = "Passwords do not match.";

    } else {

        /* Check existing email */

        $check = $conn->prepare(
            "SELECT id FROM users WHERE email = ? LIMIT 1"
        );

        $check->bind_param("s", $email);
        $check->execute();

        $existing = $check->get_result();


        if ($existing->num_rows > 0) {

            $registerError = "This email already exists. Please login.";

        } else {

            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );


            $stmt = $conn->prepare(
                "INSERT INTO users
                (name, email, password, role)
                VALUES (?, ?, ?, 'customer')"
            );

            $stmt->bind_param(
                "sss",
                $name,
                $email,
                $hashedPassword
            );


            if ($stmt->execute()) {

                $newUserId = $stmt->insert_id;

                session_regenerate_id(true);

                $_SESSION["user_id"] = $newUserId;
                $_SESSION["user_name"] = $name;
                $_SESSION["user_email"] = $email;
                $_SESSION["role"] = "customer";

                header("Location: index.php");
                exit;

            } else {

                $registerError =
                    "Account could not be created. Please try again.";

            }

            $stmt->close();
        }

        $check->close();
    }
}

?>


<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Login | Tiny Threads</title>


    <style>

    /* =====================================================
       PAGE
       ===================================================== */

    * {
        box-sizing: border-box;
    }


    body {

        margin: 0;

        font-family:
            Arial,
            Helvetica,
            sans-serif;

        background: #fffaf8;

        color: #342a2b;
    }


    /* =====================================================
       LOGIN PAGE
       ===================================================== */

    .login-page {

        min-height: 100vh;

        display: flex;

        align-items: center;

        justify-content: center;

        padding: 40px 20px;

        background: #fffaf8;
    }


    /* =====================================================
       CARD
       ===================================================== */

    .login-card {

        width: 100%;

        max-width: 480px;

        background: #ffffff;

        border: 1px solid #eadbda;

        border-radius: 24px;

        padding: 42px 40px 38px;

        position: relative;

        box-shadow:
            0 18px 45px rgba(91, 42, 48, 0.10);
    }


    /* =====================================================
       CLOSE
       ===================================================== */

    .login-close {

        position: absolute;

        top: 16px;

        right: 16px;

        width: 40px;

        height: 40px;

        border: none;

        border-radius: 50%;

        background: #f8ebe8;

        color: #742b36;

        font-size: 28px;

        font-weight: 300;

        line-height: 1;

        display: flex;

        align-items: center;

        justify-content: center;

        cursor: pointer;

        transition: 0.2s ease;
    }


    .login-close:hover {

        background: #742b36;

        color: #ffffff;

        transform: rotate(90deg);
    }


    .login-close:active {

        transform:
            rotate(90deg)
            scale(0.90);
    }


    /* =====================================================
       LOGO
       ===================================================== */

    .login-logo {

        display: block;

        width: 74px;

        height: 74px;

        object-fit: contain;

        margin: 0 auto 19px;
    }


    /* =====================================================
       WELCOME
       ===================================================== */

    .login-welcome {

        text-align: center;

        color: #9a6065;

        font-size: 11px;

        font-weight: 700;

        letter-spacing: 3px;

        margin-bottom: 9px;
    }


    /* =====================================================
       TITLE
       ===================================================== */

    .login-card h1 {

        margin: 0;

        text-align: center;

        color: #332a2b;

        font-size: 28px;

        line-height: 1.25;

        font-weight: 700;
    }


    /* =====================================================
       SUBTITLE
       ===================================================== */

    .login-subtitle {

        text-align: center;

        color: #806f70;

        font-size: 13px;

        line-height: 1.6;

        margin: 13px 0 29px;
    }


    /* =====================================================
       ERROR / SUCCESS
       ===================================================== */

    .login-message {

        width: 100%;

        padding: 11px 13px;

        margin-bottom: 20px;

        border-radius: 8px;

        text-align: center;

        font-size: 13px;

        line-height: 1.4;
    }


    .login-error {

        background: #fff0f0;

        color: #9b3333;
    }


    .login-success {

        background: #eef9f0;

        color: #397144;
    }


    /* =====================================================
       FORM
       ===================================================== */

    .login-form {

        width: 100%;
    }


    .form-group {

        margin-bottom: 18px;
    }


    .form-group label {

        display: block;

        color: #342a2b;

        font-size: 14px;

        font-weight: 600;

        margin-bottom: 8px;
    }


    /* =====================================================
       INPUT
       ===================================================== */

    .login-form input {

        width: 100%;

        height: 48px;

        padding: 0 14px;

        background: #ffffff;

        border: 1px solid #dfcfce;

        border-radius: 9px;

        color: #342a2b;

        font-size: 14px;

        outline: none;

        transition:
            border-color 0.2s ease,
            box-shadow 0.2s ease;
    }


    .login-form input::placeholder {

        color: #9a8b8b;
    }


    .login-form input:focus {

        border-color: #742b36;

        box-shadow:
            0 0 0 3px
            rgba(116, 43, 54, 0.10);
    }


    /* =====================================================
       PASSWORD
       ===================================================== */

    .password-wrapper {

        position: relative;
    }


    .password-wrapper input {

        padding-right: 48px;
    }


    .password-toggle {

        position: absolute;

        right: 13px;

        top: 50%;

        transform: translateY(-50%);

        border: none;

        background: transparent;

        color: #5d4b4d;

        cursor: pointer;

        font-size: 15px;

        padding: 6px;
    }


    .password-toggle:hover {

        color: #742b36;
    }


    /* =====================================================
       MAIN LOGIN BUTTON
       ===================================================== */

    .login-submit {

        width: 100%;

        height: 48px;

        margin-top: 2px;

        border: none;

        border-radius: 9px;

        background: #742b36;

        color: #ffffff;

        font-size: 14px;

        font-weight: 700;

        cursor: pointer;

        box-shadow:
            0 7px 16px
            rgba(116, 43, 54, 0.18);

        transition:
            background 0.2s ease,
            transform 0.15s ease,
            box-shadow 0.2s ease;
    }


    .login-submit:hover {

        background: #853541;

        box-shadow:
            0 9px 20px
            rgba(116, 43, 54, 0.25);
    }


    .login-submit:active {

        background: #5d202a;

        transform: scale(0.97);

        box-shadow: none;
    }


    /* =====================================================
       DIVIDER
       ===================================================== */

    .login-divider {

        display: flex;

        align-items: center;

        gap: 12px;

        margin: 27px 0;
    }


    .login-divider::before,
    .login-divider::after {

        content: "";

        flex: 1;

        height: 1px;

        background: #eadcda;
    }


    .login-divider span {

        color: #9b7779;

        font-size: 11px;

        font-weight: 500;
    }


    /* =====================================================
       CREATE ACCOUNT BUTTON
       ===================================================== */

    .create-account-btn {

        width: 100%;

        height: 47px;

        display: flex;

        align-items: center;

        justify-content: center;

        border: 1px solid #d9c1c1;

        border-radius: 9px;

        background: #ffffff;

        color: #742b36;

        font-size: 13px;

        font-weight: 700;

        cursor: pointer;

        transition:
            background 0.2s ease,
            color 0.2s ease,
            border-color 0.2s ease,
            transform 0.15s ease;
    }


    .create-account-btn:hover {

        background: #f8eeee;

        border-color: #742b36;

        color: #742b36;
    }


    .create-account-btn:active {

        background: #742b36;

        color: #ffffff;

        transform: scale(0.97);
    }


    /* =====================================================
       REGISTER AREA
       ===================================================== */

    .register-area {

        display: none;
    }


    .register-area.show {

        display: block;
    }


    .login-area.hide {

        display: none;
    }


    .register-title {

        text-align: center;

        font-size: 24px;

        color: #332a2b;

        margin:
            0 0 8px;
    }


    .register-subtitle {

        text-align: center;

        color: #806f70;

        font-size: 13px;

        margin:
            0 0 24px;
    }


    .back-login {

        width: 100%;

        height: 45px;

        margin-top: 10px;

        border: 1px solid #d9c1c1;

        border-radius: 9px;

        background: #ffffff;

        color: #742b36;

        font-size: 13px;

        font-weight: 600;

        cursor: pointer;
    }


    .back-login:hover {

        background: #f8eeee;
    }


    /* =====================================================
       MOBILE
       ===================================================== */

    @media (max-width: 600px) {

        .login-page {

            padding: 25px 15px;
        }


        .login-card {

            max-width: 430px;

            padding:
                36px 25px 32px;

            border-radius: 20px;
        }


        .login-logo {

            width: 68px;

            height: 68px;

            margin-bottom: 17px;
        }


        .login-card h1 {

            font-size: 25px;
        }


        .login-subtitle {

            font-size: 12px;

            margin-bottom: 25px;
        }
    }


    @media (max-width: 400px) {

        .login-card {

            padding:
                32px 20px 28px;
        }


        .login-card h1 {

            font-size: 23px;
        }


        .login-welcome {

            letter-spacing: 2.5px;
        }
    }

    </style>

</head>


<body>


<div class="login-page">


    <div class="login-card">


        <!-- CLOSE -->
        <button
            type="button"
            class="login-close"
            onclick="window.location.href='index.php'"
            aria-label="Close"
        >
            ×
        </button>


        <!-- =================================================
             LOGIN AREA
             ================================================= -->

        <div
            class="login-area <?php
                echo $showRegister ? 'hide' : '';
            ?>"
            id="loginArea"
        >


            <img
                src="images/tiny_threads_logo.png"
                alt="Tiny Threads"
                class="login-logo"
            >


            <div class="login-welcome">
                WELCOME BACK
            </div>


            <h1>
                Login to Tiny Threads
            </h1>


            <p class="login-subtitle">
                Sign in to manage your orders and shopping experience.
            </p>


            <?php if ($loginError !== ""): ?>

                <div class="login-message login-error">
                    <?php echo htmlspecialchars($loginError); ?>
                </div>

            <?php endif; ?>


            <form
                method="POST"
                class="login-form"
            >


                <!-- EMAIL -->

                <div class="form-group">

                    <label for="loginEmail">
                        Email
                    </label>

                    <input
                        type="email"
                        id="loginEmail"
                        name="email"
                        placeholder="Enter email"
                        required
                        autocomplete="email"
                    >

                </div>


                <!-- PASSWORD -->

                <div class="form-group">

                    <label for="loginPassword">
                        Password
                    </label>


                    <div class="password-wrapper">

                        <input
                            type="password"
                            id="loginPassword"
                            name="password"
                            placeholder="Enter password"
                            required
                            autocomplete="current-password"
                        >


                        <button
                            type="button"
                            class="password-toggle"
                            onclick="togglePassword('loginPassword', this)"
                            aria-label="Show password"
                        >
                            ◉
                        </button>

                    </div>

                </div>


                <!-- LOGIN -->

                <button
                    type="submit"
                    name="login"
                    class="login-submit"
                >
                    LOGIN
                </button>

            </form>


            <!-- OR -->

            <div class="login-divider">
                <span>OR</span>
            </div>


            <!-- CREATE ACCOUNT -->

            <button
                type="button"
                class="create-account-btn"
                onclick="showRegister()"
            >
                CREATE ACCOUNT
            </button>

        </div>


        <!-- =================================================
             REGISTER AREA
             ================================================= -->

        <div
            class="register-area <?php
                echo $showRegister ? 'show' : '';
            ?>"
            id="registerArea"
        >


            <img
                src="images/tiny_threads_logo.png"
                alt="Tiny Threads"
                class="login-logo"
            >


            <div class="login-welcome">
                WELCOME
            </div>


            <h2 class="register-title">
                Create Account
            </h2>


            <p class="register-subtitle">
                Create your Tiny Threads customer account.
            </p>


            <?php if ($registerError !== ""): ?>

                <div class="login-message login-error">
                    <?php echo htmlspecialchars($registerError); ?>
                </div>

            <?php endif; ?>


            <form
                method="POST"
                class="login-form"
            >


                <!-- NAME -->

                <div class="form-group">

                    <label for="registerName">
                        Full Name
                    </label>

                    <input
                        type="text"
                        id="registerName"
                        name="name"
                        placeholder="Enter your name"
                        required
                    >

                </div>


                <!-- EMAIL -->

                <div class="form-group">

                    <label for="registerEmail">
                        Email
                    </label>

                    <input
                        type="email"
                        id="registerEmail"
                        name="register_email"
                        placeholder="Enter email"
                        required
                    >

                </div>


                <!-- PASSWORD -->

                <div class="form-group">

                    <label for="registerPassword">
                        Password
                    </label>

                    <div class="password-wrapper">

                        <input
                            type="password"
                            id="registerPassword"
                            name="register_password"
                            placeholder="Minimum 6 characters"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            onclick="togglePassword('registerPassword', this)"
                        >
                            ◉
                        </button>

                    </div>

                </div>


                <!-- CONFIRM PASSWORD -->

                <div class="form-group">

                    <label for="confirmPassword">
                        Confirm Password
                    </label>

                    <div class="password-wrapper">

                        <input
                            type="password"
                            id="confirmPassword"
                            name="confirm_password"
                            placeholder="Re-enter password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            onclick="togglePassword('confirmPassword', this)"
                        >
                            ◉
                        </button>

                    </div>

                </div>


                <!-- REGISTER -->

                <button
                    type="submit"
                    name="register"
                    class="login-submit"
                >
                    CREATE ACCOUNT
                </button>

            </form>


            <!-- BACK TO LOGIN -->

            <button
                type="button"
                class="back-login"
                onclick="showLogin()"
            >
                BACK TO LOGIN
            </button>

        </div>

    </div>

</div>


<script>

/* =========================================================
   SHOW REGISTER
   ========================================================= */

function showRegister() {

    document
        .getElementById("loginArea")
        .classList.add("hide");

    document
        .getElementById("registerArea")
        .classList.add("show");
}


/* =========================================================
   SHOW LOGIN
   ========================================================= */

function showLogin() {

    document
        .getElementById("registerArea")
        .classList.remove("show");

    document
        .getElementById("loginArea")
        .classList.remove("hide");
}


/* =========================================================
   PASSWORD SHOW / HIDE
   ========================================================= */

function togglePassword(inputId, button) {

    const input =
        document.getElementById(inputId);

    if (input.type === "password") {

        input.type = "text";

        button.textContent = "◉";

    } else {

        input.type = "password";

        button.textContent = "◉";
    }
}

</script>


</body>

</html>