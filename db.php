<?php
$dbConfig = [
    // Local development defaults. Production values belong in db.local.php.
    "host" => "localhost",
    "port" => 3306,
    "username" => "root",
    "password" => "",
    "database" => "orders_db",
];

$localConfigPath = __DIR__ . "/db.local.php";
if (is_file($localConfigPath)) {
    $localConfig = require $localConfigPath;
    if (is_array($localConfig)) {
        $dbConfig = array_merge($dbConfig, $localConfig);
    }
}

$conn = mysqli_connect(
    (string)$dbConfig["host"],
    (string)$dbConfig["username"],
    (string)$dbConfig["password"],
    (string)$dbConfig["database"],
    (int)$dbConfig["port"]
);

if (!$conn) {
    error_log("Database connection failed: " . mysqli_connect_error());
    http_response_code(500);
    exit("Database connection is unavailable. Check the private database configuration.");
}

mysqli_set_charset($conn, "utf8mb4");
?>
