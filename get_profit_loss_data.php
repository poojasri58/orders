<?php

require_once __DIR__ . '/auth_guard.php';
include 'db.php';

header(
    'Content-Type: application/json'
);


$order_id =
    intval(
        $_GET['order_id'] ?? 0
    );


if ($order_id <= 0)
{

    echo json_encode([

        'success' => false,

        'message' =>
            'Invalid Order ID.'

    ]);

    exit();

}


/* =====================================================
   GET ITEM NAME
===================================================== */

$sql = "

    SELECT
        item_name

    FROM order_items

    WHERE order_id = '$order_id'

    ORDER BY item_id ASC

    LIMIT 1

";


$result =
    mysqli_query(
        $conn,
        $sql
    );


if (!$result)
{

    echo json_encode([

        'success' => false,

        'message' =>
            'Item Query Error: '
            .
            mysqli_error($conn)

    ]);

    exit();

}


$row =
    mysqli_fetch_assoc(
        $result
    );


echo json_encode([

    'success' => true,

    'item_name' =>
        $row['item_name'] ?? ''

]);

?>