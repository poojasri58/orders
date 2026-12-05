<?php

require_once __DIR__ . '/auth_guard.php';
include 'db.php';

header('Content-Type: application/json');


$order_id = intval($_GET['order_id'] ?? 0);


if ($order_id <= 0) {

    echo json_encode([
        "success" => false,
        "message" => "Invalid Order ID"
    ]);

    exit();

}


$sql = "
    SELECT
        order_id,
        client_name,
        branch,
        item_code,
        quantity
    FROM orders
    WHERE order_id = ?
    LIMIT 1
";


$stmt = mysqli_prepare($conn, $sql);


if (!$stmt) {

    echo json_encode([
        "success" => false,
        "message" => mysqli_error($conn)
    ]);

    exit();

}


mysqli_stmt_bind_param(
    $stmt,
    "i",
    $order_id
);


mysqli_stmt_execute($stmt);


$result = mysqli_stmt_get_result($stmt);


if (!$result) {

    echo json_encode([
        "success" => false,
        "message" => "Unable to fetch order"
    ]);

    exit();

}


if (mysqli_num_rows($result) == 0) {

    echo json_encode([
        "success" => false,
        "message" => "Order not found"
    ]);

    exit();

}


$order = mysqli_fetch_assoc($result);


echo json_encode([

    "success" => true,

    "order_id" => $order['order_id'],

    "client_name" => $order['client_name'],

    "branch" => $order['branch'],

    "item_code" => $order['item_code'],

    "quantity" => $order['quantity']

]);


mysqli_stmt_close($stmt);

mysqli_close($conn);

?>