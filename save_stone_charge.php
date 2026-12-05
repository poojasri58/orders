<?php

require_once __DIR__ . '/auth_guard.php';
include 'db.php';


/* =========================================================
   CHECK REQUEST
========================================================= */

if (
    $_SERVER['REQUEST_METHOD']
    !== 'POST'
) {

    header(
        "Location: stone_charge.php"
    );

    exit();

}


/* =========================================================
   GET ITEM ID
========================================================= */

$item_id =
    intval(
        $_POST['item_id'] ?? 0
    );


if ($item_id <= 0) {

    die(
        "Invalid Item ID."
    );

}


/* =========================================================
   FETCH ITEM FROM ORDER_ITEMS
========================================================= */

$sql = "

    SELECT

        item_id,
        order_id,
        item_name,

        re_weight,
        crystal_weight,
        pearl_weight,
        enamel_weight,
        cz_weight

    FROM order_items

    WHERE item_id = '$item_id'

    LIMIT 1

";


$result =
    mysqli_query(
        $conn,
        $sql
    );


if (!$result) {

    die(
        "Item Query Error: "
        . mysqli_error($conn)
    );

}


if (
    mysqli_num_rows($result)
    == 0
) {

    die(
        "Item not found."
    );

}


$item =
    mysqli_fetch_assoc(
        $result
    );


/* =========================================================
   GET VALUES FROM EXISTING ITEM
========================================================= */

$order_id =
    intval(
        $item['order_id']
    );


$item_name =
    mysqli_real_escape_string(
        $conn,
        $item['item_name']
    );


$re_weight =
    floatval(
        $item['re_weight']
    );


$crystal_weight =
    floatval(
        $item['crystal_weight']
    );


$pearl_weight =
    floatval(
        $item['pearl_weight']
    );


$enamel_weight =
    floatval(
        $item['enamel_weight']
    );


$cz_weight =
    floatval(
        $item['cz_weight']
    );


/* =========================================================
   CALCULATE
========================================================= */

$re_amount =
    $re_weight * 275;


$crystal_amount =
    $crystal_weight * 150;


$pearl_amount =
    $pearl_weight * 500;


$enamel_amount =
    $enamel_weight * 400;


$cz_amount =
    $cz_weight * 400;


$total_stone_charge =

    $re_amount +

    $crystal_amount +

    $pearl_amount +

    $enamel_amount +

    $cz_amount;


/* =========================================================
   INSERT
========================================================= */

$sql = "

    INSERT INTO stone_charges

    (

        order_id,
        item_id,
        item_name,

        re_weight,
        crystal_weight,
        pearl_weight,
        enamel_weight,
        cz_weight,

        total_stone_charge

    )

    VALUES

    (

        '$order_id',
        '$item_id',
        '$item_name',

        '$re_weight',
        '$crystal_weight',
        '$pearl_weight',
        '$enamel_weight',
        '$cz_weight',

        '$total_stone_charge'

    )

";


if (
    mysqli_query(
        $conn,
        $sql
    )
) {

    echo "

    <script>

        alert(
            'Stone Charge added successfully!'
        );

        window.location =
            'stone_charge.php';

    </script>

    ";

}
else {

    echo "

    <script>

        alert(" .

        json_encode(
            "Stone Charge Error: "
            . mysqli_error($conn)
        )

        . ");

        window.location =
            'stone_charge.php';

    </script>

    ";

}


mysqli_close($conn);

?>