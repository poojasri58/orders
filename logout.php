<?php

session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

require_once "db.php";


/* Update the exact session activity record */

if (isset($_SESSION["session_activity_id"])) {

    $sessionActivityId =
        $_SESSION["session_activity_id"];


    $stmt = $conn->prepare(
        "UPDATE session_activity
         SET
            logout_time = NOW(),
            session_status = 'Logged Out'
         WHERE session_id = ?"
    );


    $stmt->bind_param(
        "i",
        $sessionActivityId
    );


    $stmt->execute();

    $stmt->close();
}


/* Destroy PHP session */

$_SESSION = array();

$cookieParams = session_get_cookie_params();
setcookie(
    session_name(),
    "",
    time() - 42000,
    $cookieParams["path"],
    $cookieParams["domain"],
    $cookieParams["secure"],
    $cookieParams["httponly"]
);

session_destroy();


/* Return to Login */

header("Location: Login.php");

exit;

?>