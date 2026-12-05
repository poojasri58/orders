<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
    $scriptName = basename($_SERVER["SCRIPT_NAME"] ?? "");

    if (strpos($scriptName, "get_") === 0) {
        http_response_code(401);
        header("Content-Type: application/json; charset=utf-8");
        echo json_encode([
            "success" => false,
            "message" => "Authentication required."
        ]);
    } else {
        header("Location: Login.php");
    }

    exit;
}

// Shared module pages should return each account type to its own dashboard.
$dashboardUrl = strtoupper(trim($_SESSION["role"] ?? "")) === "STAFF"
    ? "staff_dashboard.php"
    : "dashboard.php";
