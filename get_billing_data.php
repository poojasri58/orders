<?php
require_once __DIR__ . '/auth_guard.php';
include 'db.php';

header('Content-Type: application/json');

$stoneTable = 'stone_charges';


$order_id =
    intval(
        $_GET['order_id'] ?? 0
    );


if ($order_id <= 0) {

    echo json_encode([

        'success' => false,

        'message' =>
            'Invalid Order ID.'

    ]);

    exit();
}


/* =====================================================
   ITEM TOTALS
===================================================== */

$itemSql = "

    SELECT

        COALESCE(
            SUM(gross_weight),
            0
        ) AS gwt,

        COALESCE(
            SUM(stone_weight),
            0
        ) AS stone_wt,

        COALESCE(
            SUM(net_weight),
            0
        ) AS net_weight,

        COALESCE(
            SUM(pure_weight),
            0
        ) AS pure

    FROM order_items

    WHERE order_id = '$order_id'

";


$itemResult =
    mysqli_query(
        $conn,
        $itemSql
    );


if (!$itemResult) {

    echo json_encode([

        'success' => false,

        'message' =>
            'Item calculation error: '
            .
            mysqli_error($conn)

    ]);

    exit();
}


$itemData =
    mysqli_fetch_assoc(
        $itemResult
    );


/* =====================================================
   STONE CHARGE
===================================================== */

$stoneSql = "

    SELECT

        COALESCE(
            SUM(total_stone_charge),
            0
        ) AS total_stone_charge

    FROM `$stoneTable`

    WHERE order_id = '$order_id'

";


$stoneResult =
    mysqli_query(
        $conn,
        $stoneSql
    );


if (!$stoneResult) {

    echo json_encode([

        'success' => false,

        'message' =>
            'Stone charge calculation error: '
            .
            mysqli_error($conn)

    ]);

    exit();
}


$stoneData =
    mysqli_fetch_assoc(
        $stoneResult
    );


/* =====================================================
   HM CHARGE
===================================================== */

$hmSql = "

    SELECT

        COALESCE(
            SUM(cost),
            0
        ) AS total_hm_charge

    FROM hm_charges

    WHERE order_id = '$order_id'

";


$hmResult =
    mysqli_query(
        $conn,
        $hmSql
    );


if (!$hmResult) {

    echo json_encode([

        'success' => false,

        'message' =>
            'HM charge calculation error: '
            .
            mysqli_error($conn)

    ]);

    exit();
}


$hmData =
    mysqli_fetch_assoc(
        $hmResult
    );


/* =====================================================
   RETURN DATA
===================================================== */

echo json_encode([

    'success' => true,

    'gwt' =>
        (float)$itemData['gwt'],

    'stone_wt' =>
        (float)$itemData['stone_wt'],

    'net_weight' =>
        (float)$itemData['net_weight'],

    'pure' =>
        (float)$itemData['pure'],

    'total_stone_charge' =>
        (float)$stoneData[
            'total_stone_charge'
        ],

    'total_hm_charge' =>
        (float)$hmData[
            'total_hm_charge'
        ]

]);

?>