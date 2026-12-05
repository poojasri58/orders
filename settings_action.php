<?php

session_start();

require_once __DIR__ . "/auth_guard.php";
include "db.php";


/* =========================================================
   ADMIN ACCESS ONLY
========================================================= */

if (
    !isset($_SESSION["logged_in"]) ||
    $_SESSION["logged_in"] !== true
) {
    header("Location: Login.php");
    exit;
}

if (strtoupper($_SESSION["role"] ?? "") !== "ADMIN") {
    header("Location: dashboard.php");
    exit;
}


/* =========================================================
   REDIRECT WITH MESSAGE
========================================================= */

function redirectSettings($message, $type = "success")
{
    $_SESSION["settings_message"] = $message;
    $_SESSION["settings_message_type"] = $type;

    header("Location: settings.php");
    exit;
}


/* =========================================================
   CHECK REQUEST
========================================================= */

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: settings.php");
    exit;

}

$action = $_POST["action"] ?? "";


/* =========================================================
   CHANGE ADMIN USERNAME
========================================================= */

if ($action === "change_admin_username") {

    $new_username = trim($_POST["new_username"] ?? "");


    /* Gmail validation */

    if (!filter_var($new_username, FILTER_VALIDATE_EMAIL)) {

        redirectSettings(
            "Please enter a valid Gmail address.",
            "error"
        );

    }

    if (
        !preg_match(
            '/^[a-zA-Z0-9._%+-]+@gmail\.com$/i',
            $new_username
        )
    ) {

        redirectSettings(
            "Admin username must be a Gmail address.",
            "error"
        );

    }


    /* Check duplicate */

    $stmt = $conn->prepare("
        SELECT user_id
        FROM users
        WHERE username = ?
        AND user_id != ?
        LIMIT 1
    ");

    $stmt->bind_param(
        "si",
        $new_username,
        $_SESSION["user_id"]
    );

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $stmt->close();

        redirectSettings(
            "This username is already being used.",
            "error"
        );

    }

    $stmt->close();


    /* Update username */

    $stmt = $conn->prepare("
        UPDATE users
        SET username = ?
        WHERE user_id = ?
        AND UPPER(role) = 'ADMIN'
    ");

    $stmt->bind_param(
        "si",
        $new_username,
        $_SESSION["user_id"]
    );

    if ($stmt->execute()) {

        $_SESSION["username"] = $new_username;

        $stmt->close();

        redirectSettings(
            "Admin username changed successfully."
        );

    } else {

        $stmt->close();

        redirectSettings(
            "Unable to change Admin username.",
            "error"
        );

    }
}


/* =========================================================
   CHANGE ADMIN PASSWORD
========================================================= */

if ($action === "change_admin_password") {

    $current_password = $_POST["current_password"] ?? "";

    $new_password = $_POST["new_password"] ?? "";

    $confirm_password = $_POST["confirm_password"] ?? "";


    if ($new_password !== $confirm_password) {

        redirectSettings(
            "New passwords do not match.",
            "error"
        );

    }


    if (strlen($new_password) < 6) {

        redirectSettings(
            "Password must contain at least 6 characters.",
            "error"
        );

    }


    /* Get current password */

    $stmt = $conn->prepare("
        SELECT password
        FROM users
        WHERE user_id = ?
        AND UPPER(role) = 'ADMIN'
        LIMIT 1
    ");

    $stmt->bind_param(
        "i",
        $_SESSION["user_id"]
    );

    $stmt->execute();

    $result = $stmt->get_result();

    $admin = $result->fetch_assoc();

    $stmt->close();


    if (!$admin) {

        redirectSettings(
            "Admin account not found.",
            "error"
        );

    }


    if (
        !password_verify(
            $current_password,
            $admin["password"]
        )
    ) {

        redirectSettings(
            "Current password is incorrect.",
            "error"
        );

    }


    /* Hash new password */

    $hashed_password = password_hash(
        $new_password,
        PASSWORD_DEFAULT
    );


    $stmt = $conn->prepare("
        UPDATE users
        SET password = ?
        WHERE user_id = ?
        AND UPPER(role) = 'ADMIN'
    ");

    $stmt->bind_param(
        "si",
        $hashed_password,
        $_SESSION["user_id"]
    );

    if ($stmt->execute()) {

        $stmt->close();

        redirectSettings(
            "Admin password changed successfully."
        );

    } else {

        $stmt->close();

        redirectSettings(
            "Unable to change Admin password.",
            "error"
        );

    }
}


/* =========================================================
   ADD STAFF ACCOUNT
========================================================= */

if ($action === "add_worker") {

    $username = trim(
        $_POST["worker_username"] ?? ""
    );

    $password = $_POST["worker_password"] ?? "";

    $confirm_password =
        $_POST["worker_confirm_password"] ?? "";


    /* Gmail validation */

    if (
        !filter_var(
            $username,
            FILTER_VALIDATE_EMAIL
        )
    ) {

        redirectSettings(
            "Please enter a valid Gmail address.",
            "error"
        );

    }


    if (
        !preg_match(
            '/^[a-zA-Z0-9._%+-]+@gmail\.com$/i',
            $username
        )
    ) {

        redirectSettings(
            "Staff username must be a Gmail address.",
            "error"
        );

    }


    /* Password validation */

    if (strlen($password) < 6) {

        redirectSettings(
            "Staff password must contain at least 6 characters.",
            "error"
        );

    }


    if ($password !== $confirm_password) {

        redirectSettings(
            "Staff passwords do not match.",
            "error"
        );

    }


    /* Check duplicate */

    $stmt = $conn->prepare("
        SELECT user_id
        FROM users
        WHERE username = ?
        LIMIT 1
    ");

    $stmt->bind_param(
        "s",
        $username
    );

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $stmt->close();

        redirectSettings(
            "A user with this Gmail already exists.",
            "error"
        );

    }

    $stmt->close();


    /* Hash password */

    $hashed_password = password_hash(
        $password,
        PASSWORD_DEFAULT
    );


    /* Insert Staff LOGIN account */

    $stmt = $conn->prepare("
        INSERT INTO users
        (
            username,
            password,
            role,
            account_status
        )
        VALUES
        (
            ?,
            ?,
            'Staff',
            'Active'
        )
    ");

    $stmt->bind_param(
        "ss",
        $username,
        $hashed_password
    );


    if ($stmt->execute()) {

        $stmt->close();

        redirectSettings(
            "Staff login account created successfully."
        );

    } else {

        $stmt->close();

        redirectSettings(
            "Unable to create Staff account.",
            "error"
        );

    }
}


/* =========================================================
   CHANGE STAFF PASSWORD
========================================================= */

if ($action === "change_worker_password") {

    $worker_id =
        (int)($_POST["worker_id"] ?? 0);

    $new_password =
        $_POST["new_worker_password"] ?? "";

    $confirm_password =
        $_POST["confirm_worker_password"] ?? "";


    if ($worker_id <= 0) {

        redirectSettings(
            "Invalid Staff account.",
            "error"
        );

    }


    if (strlen($new_password) < 6) {

        redirectSettings(
            "Staff password must contain at least 6 characters.",
            "error"
        );

    }


    if ($new_password !== $confirm_password) {

        redirectSettings(
            "Staff passwords do not match.",
            "error"
        );

    }


    /* Make sure selected account is actually Staff */

    $stmt = $conn->prepare("
        SELECT user_id
        FROM users
        WHERE user_id = ?
        AND UPPER(role) = 'STAFF'
        LIMIT 1
    ");

    $stmt->bind_param(
        "i",
        $worker_id
    );

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 0) {

        $stmt->close();

        redirectSettings(
            "Staff account not found.",
            "error"
        );

    }

    $stmt->close();


    /* Hash new password */

    $hashed_password = password_hash(
        $new_password,
        PASSWORD_DEFAULT
    );


    $stmt = $conn->prepare("
        UPDATE users
        SET password = ?
        WHERE user_id = ?
        AND UPPER(role) = 'STAFF'
    ");

    $stmt->bind_param(
        "si",
        $hashed_password,
        $worker_id
    );


    if ($stmt->execute()) {

        $stmt->close();

        redirectSettings(
            "Staff password changed successfully."
        );

    } else {

        $stmt->close();

        redirectSettings(
            "Unable to change Staff password.",
            "error"
        );

    }
}


/* =========================================================
   DELETE STAFF LOGIN ACCOUNT
========================================================= */

if ($action === "delete_worker") {

    $worker_id =
        (int)($_POST["worker_id"] ?? 0);


    if ($worker_id <= 0) {

        redirectSettings(
            "Invalid Staff account.",
            "error"
        );

    }


    /* Verify that this is a Staff login account */

    $stmt = $conn->prepare("
        SELECT user_id, username
        FROM users
        WHERE user_id = ?
        AND UPPER(role) = 'STAFF'
        LIMIT 1
    ");

    $stmt->bind_param(
        "i",
        $worker_id
    );

    $stmt->execute();

    $result = $stmt->get_result();

    $worker = $result->fetch_assoc();

    $stmt->close();


    if (!$worker) {

        redirectSettings(
            "Staff login account not found.",
            "error"
        );

    }


    /* =====================================================
       DELETE ONLY FROM USERS

       DOES NOT TOUCH WORKERS TABLE
    ===================================================== */

    $stmt = $conn->prepare("
        DELETE FROM users
        WHERE user_id = ?
        AND UPPER(role) = 'STAFF'
    ");

    $stmt->bind_param(
        "i",
        $worker_id
    );


    if ($stmt->execute()) {

        $stmt->close();

        redirectSettings(
            "Staff login account deleted successfully."
        );

    } else {

        $stmt->close();

        redirectSettings(
            "Unable to delete Staff login account.",
            "error"
        );

    }
}


/* =========================================================
   UNKNOWN ACTION
========================================================= */

redirectSettings(
    "Invalid settings action.",
    "error"
);

?>