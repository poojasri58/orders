<?php

require_once __DIR__ . '/auth_guard.php';
include 'db.php';

$stoneTable = 'stone_charges';


if (
    $_SERVER['REQUEST_METHOD']
    !==
    'POST'
) {

    header(
        'Location: billing.php'
    );

    exit();
}




$order_id =
    intval(
        $_POST['order_id'] ?? 0
    );


$rate_fix =
    (float)(
        $_POST['rate_fix'] ?? 0
    );


if ($order_id <= 0) {

    die(
        'Invalid Order ID.'
    );
}


if ($rate_fix < 0) {

    die(
        'Invalid Rate Fix.'
    );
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

    die(
        'Item Query Error: '
        .
        mysqli_error($conn)
    );
}


$item =
    mysqli_fetch_assoc(
        $itemResult
    );


$gwt =
    (float)$item['gwt'];


$stone_wt =
    (float)$item['stone_wt'];


$net_weight =
    (float)$item['net_weight'];


$pure =
    (float)$item['pure'];


/* =====================================================
   STONE CHARGE TOTAL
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

    die(
        'Stone Charge Query Error: '
        .
        mysqli_error($conn)
    );
}


$stone =
    mysqli_fetch_assoc(
        $stoneResult
    );


$total_stone_charge =
    (float)$stone[
        'total_stone_charge'
    ];


/* =====================================================
   HM CHARGE TOTAL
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

    die(
        'HM Charge Query Error: '
        .
        mysqli_error($conn)
    );
}


$hm =
    mysqli_fetch_assoc(
        $hmResult
    );


$total_hm_charge =
    (float)$hm[
        'total_hm_charge'
    ];


/* =====================================================
   BILLING CALCULATIONS
===================================================== */


/*
    rate_without_tax =
    rate_fix / 103
*/

$rate_without_tax =
    $rate_fix / 103;


/*
    gold_value =
    (net_weight × 92%)
    × rate_without_tax
*/

$gold_value =

    (
        $net_weight
        *
        0.92
    )
    *
    $rate_without_tax;


/*
    mc =
    (pure - net_weight × 92%)
    × rate_without_tax
*/

$mc =

    (
        $pure
        -
        (
            $net_weight
            *
            0.92
        )
    )
    *
    $rate_without_tax;


/*
    taxable_value =
    gold_value
    + mc
    + total_stone_charge
    + total_hm_charge
*/

$taxable_value =

    $gold_value

    +

    $mc

    +

    $total_stone_charge

    +

    $total_hm_charge;


/*
    gst =
    taxable_value × 3%
*/

$gst =
    $taxable_value * 0.03;


/*
    net_amount =
    taxable_value + gst
*/

$net_amount =
    $taxable_value + $gst;


/* =====================================================
   SAVE
===================================================== */

$sql = "

    INSERT INTO billing

    (

        order_id,

        rate_fix,

        rate_without_tax,

        gwt,

        stone_wt,

        net_weight,

        pure,

        gold_value,

        mc,

        total_stone_charge,

        total_hm_charge,

        taxable_value,

        gst,

        net_amount

    )

    VALUES

    (

        '$order_id',

        '$rate_fix',

        '$rate_without_tax',

        '$gwt',

        '$stone_wt',

        '$net_weight',

        '$pure',

        '$gold_value',

        '$mc',

        '$total_stone_charge',

        '$total_hm_charge',

        '$taxable_value',

        '$gst',

        '$net_amount'

    )

    ON DUPLICATE KEY UPDATE

        rate_fix =
            VALUES(rate_fix),

        rate_without_tax =
            VALUES(rate_without_tax),

        gwt =
            VALUES(gwt),

        stone_wt =
            VALUES(stone_wt),

        net_weight =
            VALUES(net_weight),

        pure =
            VALUES(pure),

        gold_value =
            VALUES(gold_value),

        mc =
            VALUES(mc),

        total_stone_charge =
            VALUES(total_stone_charge),

        total_hm_charge =
            VALUES(total_hm_charge),

        taxable_value =
            VALUES(taxable_value),

        gst =
            VALUES(gst),

        net_amount =
            VALUES(net_amount)

";


if (
    mysqli_query(
        $conn,
        $sql
    )
) {

    echo '

    <script>

        alert(
            "Billing generated successfully!"
        );

        window.location =
            "billing.php";

    </script>

    ';

}

else {

    echo '

    <script>

        alert('
        .
        json_encode(
            'Billing Error: '
            .
            mysqli_error($conn)
        )
        .
        ');

        window.location =
            "billing.php";

    </script>

    ';

}

?>