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
        "Location: hm_charge.php"
    );

    exit();

}


/* =========================================================
   GET IDS
========================================================= */

$hm_charge_id =
    intval(
        $_POST['hm_charge_id']
        ?? 0
    );


$item_id =
    intval(
        $_POST['item_id']
        ?? 0
    );


if (
    $hm_charge_id <= 0 ||
    $item_id <= 0
) {

    die(
        "Invalid HM Charge or Item ID."
    );

}


/* =========================================================
   GET ITEM
========================================================= */

$sql = "

    SELECT

        item_id,

        order_id,

        item_name,

        no_pcs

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
   ITEM VALUES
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


$no_pcs =
    intval(
        $item['no_pcs']
    );


/* =========================================================
   RATE
========================================================= */

$rate =
    floatval(
        $_POST['rate']
        ?? 0
    );


if ($rate < 0) {

    $rate = 0;

}


/* =========================================================
   COST
========================================================= */

$cost =
    $rate * $no_pcs;


/* =========================================================
   UPDATE
========================================================= */

$sql = "

    UPDATE hm_charges

    SET

        order_id =
            '$order_id',

        item_id =
            '$item_id',

        item_name =
            '$item_name',

        rate =
            '$rate',

        no_pcs =
            '$no_pcs',

        cost =
            '$cost'

    WHERE hm_charge_id =
        '$hm_charge_id'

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
            'HM Charge updated successfully!'
        );

        window.location =
            'hm_charge.php';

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
            'edit_hm_charge.php?id="
            . $hm_charge_id .
            "';

    </script>

    ";

}


mysqli_close($conn);

?>