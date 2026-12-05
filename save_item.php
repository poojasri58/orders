<?php

require_once __DIR__ . '/auth_guard.php';
include 'db.php';


if (
    $_SERVER['REQUEST_METHOD']
    !== 'POST'
) {

    header("Location: items.php");

    exit();

}


/* =====================================================
   GET ORDER ID
   ===================================================== */


$order_id = intval(
    $_POST['order_id'] ?? 0
);


if ($order_id <= 0) {

    die("Invalid Order ID.");

}


/* =====================================================
   FETCH BRANCH FROM ORDERS
   ===================================================== */


$orderSql = "

    SELECT branch

    FROM orders

    WHERE order_id = '$order_id'

    LIMIT 1

";


$orderResult = mysqli_query(
    $conn,
    $orderSql
);


if (!$orderResult) {

    die(
        "Order Query Error: "
        . mysqli_error($conn)
    );

}


if (
    mysqli_num_rows(
        $orderResult
    ) == 0
) {

    die("Order not found.");

}


$order =
    mysqli_fetch_assoc(
        $orderResult
    );


$branch =
    mysqli_real_escape_string(
        $conn,
        $order['branch']
    );



/* =====================================================
   ITEM DETAILS
   ===================================================== */


$item_name =
    mysqli_real_escape_string(
        $conn,
        $_POST['item_name'] ?? ''
    );


$no_pcs =
    intval(
        $_POST['no_pcs'] ?? 0
    );


$gross_weight =
    floatval(
        $_POST['gross_weight'] ?? 0
    );


$re_weight =
    floatval(
        $_POST['re_weight'] ?? 0
    );


$crystal_weight =
    floatval(
        $_POST['crystal_weight'] ?? 0
    );


$pearl_weight =
    floatval(
        $_POST['pearl_weight'] ?? 0
    );


$enamel_weight =
    floatval(
        $_POST['enamel_weight'] ?? 0
    );


$cz_weight =
    floatval(
        $_POST['cz_weight'] ?? 0
    );


$black_beads_weight =
    floatval(
        $_POST['black_beads_weight'] ?? 0
    );


$touch =
    floatval(
        $_POST['touch'] ?? 0
    );



/* =====================================================
   CALCULATIONS
   ===================================================== */


/* Stone Weight */

$stone_weight =

    $re_weight +

    $crystal_weight +

    $pearl_weight +

    $enamel_weight +

    $cz_weight +

    $black_beads_weight;



/* Net Weight */

$net_weight =

    $gross_weight -

    $stone_weight;


if (
    $net_weight < 0
) {

    $net_weight = 0;

}


/* Pure Weight */

$pure_weight =

    ($net_weight * $touch) / 100;



/* =====================================================
   INSERT INTO ORDER_ITEMS
   ===================================================== */


$sql = "

INSERT INTO order_items

(

    order_id,

    branch_id,

    item_name,

    no_pcs,

    gross_weight,

    re_weight,

    crystal_weight,

    pearl_weight,

    enamel_weight,

    cz_weight,

    black_beads_weight,

    touch,

    stone_weight,

    net_weight,

    pure_weight

)

VALUES

(

    '$order_id',

    '$branch',

    '$item_name',

    '$no_pcs',

    '$gross_weight',

    '$re_weight',

    '$crystal_weight',

    '$pearl_weight',

    '$enamel_weight',

    '$cz_weight',

    '$black_beads_weight',

    '$touch',

    '$stone_weight',

    '$net_weight',

    '$pure_weight'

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
            'Item added successfully!'
        );

        window.location =
            'items.php';

    </script>

    ";


}
else {


    echo "

    <script>

        alert(" .

        json_encode(
            "Error: "
            . mysqli_error($conn)
        )

        . ");

        window.location =
            'items.php';

    </script>

    ";

}


mysqli_close($conn);

?>