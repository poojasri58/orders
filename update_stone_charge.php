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
   IDS
========================================================= */

$stone_charge_id =
    intval(
        $_POST['stone_charge_id']
        ?? 0
    );


$item_id =
    intval(
        $_POST['item_id']
        ?? 0
    );


if (
    $stone_charge_id <= 0 ||
    $item_id <= 0
) {

    die(
        "Invalid Stone Charge or Item ID."
    );

}


/* =========================================================
   FETCH ITEM FROM ORDER_ITEMS
========================================================= */

$sql = "

    SELECT

        item_id,
        order_id,
        item_name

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


$order_id =
    intval(
        $item['order_id']
    );


$item_name =
    mysqli_real_escape_string(
        $conn,
        $item['item_name']
    );


/* =========================================================
   GET WEIGHTS
========================================================= */

$re_weight =
    max(
        0,
        floatval(
            $_POST['re_weight']
            ?? 0
        )
    );


$crystal_weight =
    max(
        0,
        floatval(
            $_POST['crystal_weight']
            ?? 0
        )
    );


$pearl_weight =
    max(
        0,
        floatval(
            $_POST['pearl_weight']
            ?? 0
        )
    );


$enamel_weight =
    max(
        0,
        floatval(
            $_POST['enamel_weight']
            ?? 0
        )
    );


$cz_weight =
    max(
        0,
        floatval(
            $_POST['cz_weight']
            ?? 0
        )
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
   UPDATE
========================================================= */

$sql = "

    UPDATE stone_charges

    SET

        order_id =
            '$order_id',

        item_id =
            '$item_id',

        item_name =
            '$item_name',

        re_weight =
            '$re_weight',

        crystal_weight =
            '$crystal_weight',

        pearl_weight =
            '$pearl_weight',

        enamel_weight =
            '$enamel_weight',

        cz_weight =
            '$cz_weight',

        total_stone_charge =
            '$total_stone_charge'

    WHERE stone_charge_id =
        '$stone_charge_id'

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
            'Stone Charge updated successfully!'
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
            "Update Error: "
            . mysqli_error($conn)
        )

        . ");

        window.location =
            'edit_stone_charge.php?id="
            . $stone_charge_id .
            "';

    </script>

    ";

}


mysqli_close($conn);

?>