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
   FETCH ITEM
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
   GET ITEM DATA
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
   GET RATE
========================================================= */

$rate =
    floatval(
        $_POST['rate'] ?? 0
    );


if ($rate < 0) {

    $rate = 0;

}


/* =========================================================
   CALCULATE
========================================================= */

$cost =
    $rate * $no_pcs;


/* =========================================================
   INSERT
========================================================= */

$sql = "

    INSERT INTO hm_charges

    (

        order_id,

        item_id,

        item_name,

        rate,

        no_pcs,

        cost

    )

    VALUES

    (

        '$order_id',

        '$item_id',

        '$item_name',

        '$rate',

        '$no_pcs',

        '$cost'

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
            'HM Charge added successfully!'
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
            "HM Charge Error: "
            . mysqli_error($conn)
        )

        . ");

        window.location =
            'hm_charge.php';

    </script>

    ";

}


mysqli_close($conn);

?>