
<?php


session_start();

/* =========================================================
   REDIRECT IF ALREADY LOGGED IN
========================================================= */
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    if (isset($_SESSION['role'])) {
        $sessionRole = strtoupper(trim($_SESSION['role']));
        if ($sessionRole === 'ADMIN') {
            header("Location: dashboard.php");
            exit;
        } elseif ($sessionRole === 'STAFF') {
            header("Location: staff_dashboard.php");
            exit;
        }
    }
}

/* Prevent Login page from being restored from browser cache */
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

require_once "db.php";

$error = "";
$success = "";

$showSignup = isset($_GET["signup"]);


/* =========================================================
   SIGN UP
========================================================= */

if (
    $_SERVER["REQUEST_METHOD"] === "POST"
    && isset($_POST["signup"])
) {

    $email = trim($_POST["signup_email"]);
    $password = $_POST["signup_password"];
    $confirmPassword = $_POST["confirm_password"];

    $showSignup = true;


    /* Gmail validation */

    if (
        !preg_match(
            "/^[a-zA-Z0-9._%+-]+@gmail\.com$/",
            $email
        )
    ) {

        $error = "Please enter a valid Gmail address.";

    }


    /* Password validation */

    elseif (strlen($password) < 6) {

        $error =
            "Password must contain at least 6 characters.";

    }


    /* Confirm password */

    elseif ($password !== $confirmPassword) {

        $error =
            "Passwords do not match.";

    }


    else {

        /* Check if Gmail already exists */

        $check = $conn->prepare(
            "SELECT user_id
             FROM users
             WHERE username = ?
             LIMIT 1"
        );

        $check->bind_param("s", $email);

        $check->execute();

        $result = $check->get_result();


        if ($result->num_rows > 0) {

            $error =
                "This Gmail is already registered.";

        }

        else {

            /*
             * Secure password hashing
             */

            $hashedPassword =
                password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );


            /*
             * Register the Gmail
             *
             * We are using username column
             * to store the Gmail address.
             */

            $stmt = $conn->prepare(
                "INSERT INTO users
                (
                    username,
                    password,
                    account_status
                )
                VALUES
                (?, ?, 'Active')"
            );

            $stmt->bind_param(
                "ss",
                $email,
                $hashedPassword
            );


            if ($stmt->execute()) {

                $success =
                    "Account created successfully. Please login.";

                $showSignup = false;

            }

            else {

                $error =
                    "Registration failed. Please try again.";

            }

            $stmt->close();

        }

        $check->close();

    }

}


/* =========================================================
   LOGIN
========================================================= */

if (
    $_SERVER["REQUEST_METHOD"] === "POST"
    && isset($_POST["login"])
) {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];


    /* Gmail validation */

    if (
        !preg_match(
            "/^[a-zA-Z0-9._%+-]+@gmail\.com$/",
            $email
        )
    ) {

        $error =
            "Please enter a valid Gmail address.";

    }

    else {

        /*
         * Find registered Gmail
         */

        $stmt = $conn->prepare(
            "SELECT
                user_id,
                username,
                password,
                role,
                account_status
             FROM users
             WHERE username = ?
             LIMIT 1"
        );

        $stmt->bind_param(
            "s",
            $email
        );

        $stmt->execute();

        $result =
            $stmt->get_result();


        /* Gmail not registered */

        if ($result->num_rows === 0) {

            $error =
                "This Gmail is not registered. Please sign up first.";

        }

        else {

            $user =
                $result->fetch_assoc();


            /* Account status */

            if (
                $user["account_status"] !== "Active"
            ) {

                $error =
                    "Your account is inactive.";

            }


            /*
             * Check password
             */

            elseif (
    password_verify(
        $password,
        $user["password"]
    )
) {

    /* =========================================
       CREATE SECURE PHP SESSION
    ========================================= */

    session_regenerate_id(true);

    $_SESSION["logged_in"] = true;

    $_SESSION["user_id"] =
        $user["user_id"];

    $_SESSION["username"] =
        $user["username"];

    $_SESSION["role"] =
        $user["role"];

    $_SESSION["login_time"] =
        date("Y-m-d H:i:s");


    /* =========================================
       UPDATE LAST LOGIN
    ========================================= */

    $update = $conn->prepare(
        "UPDATE users
         SET last_login = NOW()
         WHERE user_id = ?"
    );

    $update->bind_param(
        "i",
        $user["user_id"]
    );

    $update->execute();

    $update->close();


    /* =========================================
       CREATE SESSION ACTIVITY
    ========================================= */

    $device =
        $_SERVER["HTTP_USER_AGENT"]
        ?? "Unknown";

    $ipAddress =
        $_SERVER["REMOTE_ADDR"]
        ?? "Unknown";

    $sessionStmt = $conn->prepare(
        "INSERT INTO session_activity
        (
            user_id,
            login_time,
            device,
            ip_address,
            session_status
        )
        VALUES
        (?, NOW(), ?, ?, 'Active')"
    );

    $sessionStmt->bind_param(
        "iss",
        $user["user_id"],
        $device,
        $ipAddress
    );

    $sessionStmt->execute();

    $_SESSION["session_activity_id"] =
        $sessionStmt->insert_id;

    $sessionStmt->close();


    /* =========================================
       GO TO DASHBOARD BASED ON ROLE
    ========================================= */

    $userRole = strtoupper(trim($user["role"] ?? ""));

    if ($userRole === "ADMIN") {

        header("Location: dashboard.php");
        exit;

    } elseif ($userRole === "STAFF") {

        header("Location: staff_dashboard.php");
        exit;

    } else {

        $error = "Invalid user role.";

    }

}

else {

    $error = "Incorrect password.";

}

$stmt->close();

    }

    }

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
BVR Brothers Jewellery and Works - Login
</title>


<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Segoe UI", Arial, sans-serif;
}


body {

    min-height: 100vh;

    background: #08231d;

    display: flex;

    justify-content: center;

    align-items: center;

    padding: 30px;
}


/* =========================================================
   MAIN CONTAINER
========================================================= */

.login-container {

    width: 1050px;

    height: 620px;

    background: #fafbf8;

    display: flex;

    overflow: hidden;

    box-shadow:
        0 20px 60px
        rgba(0,0,0,0.3);
}


/* =========================================================
   LEFT SECTION
========================================================= */

.left-section {

    width: 48%;

    padding: 30px 45px;

    background: #fafbf8;

    display: flex;

    flex-direction: column;
}


/* BRAND */

.brand {

    text-align: center;

    margin-bottom: 25px;
}


.brand-name {

    font-family: Georgia, serif;

    font-size: 19px;

    letter-spacing: 4px;

    color: #17251f;
}


.brand-subtitle {

    font-size: 9px;

    letter-spacing: 1.8px;

    color: #a27a25;

    margin-top: 5px;
}


/* =========================================================
   FORM CARD
========================================================= */

.form-card {

    border: 1px solid #222;

    border-radius: 0 35px 0 35px;

    padding: 35px;

    flex: 1;

    display: flex;

    flex-direction: column;

    justify-content: center;
}


.form-card h1 {

    text-align: center;

    font-family: Georgia, serif;

    font-size: 27px;

    color: #17251f;

    margin-bottom: 8px;
}


.welcome-text {

    text-align: center;

    font-size: 12px;

    color: #777;

    margin-bottom: 25px;
}


/* =========================================================
   ERROR / SUCCESS
========================================================= */

.error {

    background: #fff1ef;

    border: 1px solid #efc8c3;

    color: #a33d35;

    padding: 9px;

    border-radius: 5px;

    font-size: 11px;

    margin-bottom: 15px;

    text-align: center;
}


.success {

    background: #edf8ef;

    border: 1px solid #c8e8ce;

    color: #287443;

    padding: 9px;

    border-radius: 5px;

    font-size: 11px;

    margin-bottom: 15px;

    text-align: center;
}


/* =========================================================
   FORM
========================================================= */

.form-group {

    margin-bottom: 18px;
}


.form-group label {

    display: block;

    font-size: 12px;

    color: #333;

    margin-bottom: 6px;
}


.input-wrapper {

    position: relative;
}


.input-wrapper input {

    width: 100%;

    height: 42px;

    border: none;

    border-bottom:
        1px solid #d2d2d2;

    background: transparent;

    outline: none;

    padding: 0 5px;

    font-size: 13px;
}


.input-wrapper input:focus {

    border-bottom:
        1px solid #a27a25;
}


.eye {

    position: absolute;

    right: 5px;

    top: 11px;

    cursor: pointer;
}


/* =========================================================
   LOGIN OPTIONS
========================================================= */

.login-options {

    display: flex;

    justify-content: space-between;

    align-items: center;

    margin: 2px 0 20px;

    font-size: 11px;
}


.remember {

    display: flex;

    align-items: center;

    gap: 6px;

    color: #777;
}


.forgot {

    color: #a27a25;

    text-decoration: none;
}


/* =========================================================
   BUTTON
========================================================= */

.login-button {

    width: 100%;

    height: 43px;

    border: none;

    border-radius: 4px;

    background: #173c32;

    color: white;

    font-size: 13px;

    font-weight: 600;

    letter-spacing: 1px;

    cursor: pointer;
}


.login-button:hover {

    background: #0d2d25;
}


/* =========================================================
   SIGNUP
========================================================= */

.signup-text {

    text-align: center;

    margin-top: 18px;

    font-size: 11px;

    color: #777;
}


.signup-link {

    color: #a27a25;

    font-weight: 600;

    text-decoration: none;
}


/* =========================================================
   IMAGE
========================================================= */

.right-section {

    width: 52%;

    padding: 8px;

    background: #f0e8da;
}


.jewellery-image {

    width: 100%;

    height: 100%;

    object-fit: cover;

    display: block;

    border-radius: 30px 0 0 0;
}


/* =========================================================
   SECURITY
========================================================= */

.secure-text {

    text-align: center;

    margin-top: 18px;

    font-size: 10px;

    color: #999;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 800px) {

    .login-container {

        width: 100%;

        height: auto;

        flex-direction: column;
    }

    .left-section,
    .right-section {

        width: 100%;
    }

    .right-section {

        height: 450px;
    }

}

</style>

</head>


<body>


<div class="login-container">


<!-- =====================================================
     LEFT SECTION
===================================================== -->

<div class="left-section">


<div class="brand">

<div class="brand-name">
BVR Brothers Jewellery and Works
</div>

<div class="brand-subtitle">
JEWELLERY WHOLESALE MANAGEMENT SYSTEM
</div>

</div>


<div class="form-card">


<h1>

<?php

if ($showSignup) {

    echo "CREATE ACCOUNT";

} else {

    echo "WELCOME BACK";

}

?>

</h1>


<p class="welcome-text">

<?php

if ($showSignup) {

    echo "Register your Gmail to access the system";

} else {

    echo "Sign in to access your management dashboard";

}

?>

</p>


<?php if ($error !== ""): ?>

<div class="error">

<?php
echo htmlspecialchars($error);
?>

</div>

<?php endif; ?>


<?php if ($success !== ""): ?>

<div class="success">

<?php
echo htmlspecialchars($success);
?>

</div>

<?php endif; ?>


<!-- =====================================================
     SIGN UP FORM
===================================================== -->

<?php if ($showSignup): ?>


<form
method="POST"
action="Login.php">


<div class="form-group">

<label>
Gmail
</label>

<div class="input-wrapper">

<input
type="email"
name="signup_email"
placeholder="Enter your Gmail address"
required>

</div>

</div>


<div class="form-group">

<label>
Password
</label>

<div class="input-wrapper">

<input
type="password"
name="signup_password"
placeholder="Create a password"
required>

</div>

</div>


<div class="form-group">

<label>
Confirm Password
</label>

<div class="input-wrapper">

<input
type="password"
name="confirm_password"
placeholder="Confirm your password"
required>

</div>

</div>


<button
type="submit"
name="signup"
class="login-button">

SIGN UP

</button>


<div class="signup-text">

Already have an account?

<a
href="Login.php"
class="signup-link">

Login

</a>

</div>


</form>


<?php else: ?>


<!-- =====================================================
     LOGIN FORM
===================================================== -->

<form
method="POST"
action="Login.php">


<div class="form-group">

<label>
Username
</label>

<div class="input-wrapper">

<input
type="email"
name="email"
placeholder="Enter your Gmail address"
required>

</div>

</div>


<div class="form-group">

<label>
Password
</label>

<div class="input-wrapper">

<input
type="password"
id="loginPassword"
name="password"
placeholder="Enter your password"
required>

<span
class="eye"
onclick="togglePassword()">

👁

</span>

</div>

</div>


<div class="login-options">

<label class="remember">

<input
type="checkbox"
name="remember">

Remember me

</label>


<a
href="forgot_password.php"
class="forgot">

Forgot Password?

</a>

</div>


<button
type="submit"
name="login"
class="login-button">

LOGIN

</button>


<div class="signup-text">

Don't have an account?

<a
href="Login.php?signup=1"
class="signup-link">

Sign Up

</a>

</div>


<div class="secure-text">

🔒 Secure Login • Your information is protected

</div>


</form>


<?php endif; ?>


</div>

</div>


<!-- =====================================================
     RIGHT JEWELLERY IMAGE
===================================================== -->

<div class="right-section">

<img
src="jewellery.jpg.png"
alt="Celestial Charms Jewellery"
class="jewellery-image">

</div>


</div>


<script>

function togglePassword() {

    const password =
        document.getElementById(
            "loginPassword"
        );

    if (password.type === "password") {

        password.type = "text";

    } else {

        password.type = "password";

    }

}

</script>

</script>


</body>

</html>
