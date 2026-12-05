<?php

require_once __DIR__ . '/auth_guard.php';
include 'db.php';


if (
    $_SERVER['REQUEST_METHOD']
    !==
    'POST'
)
{

    header(
        'Location: profit_loss.php'
    );

    exit();

}


/* =====================================================
   INPUTS
===================================================== */

$order_id =
    intval(
        $_POST['order_id'] ?? 0
    );


$item_name =
    trim(
        $_POST['item_name'] ?? ''
    );


$gold_weight =
    (float)(
        $_POST['gold_weight'] ?? 0
    );


$hm =
    (float)(
        $_POST['hm'] ?? 0
    );


$gold_rate =
    (float)(
        $_POST['gold_rate'] ?? 0
    );


$returned_after_3_months =
    isset(
        $_POST['returned_after_3_months']
    );


/* =====================================================
   VALIDATION
===================================================== */

if (
    $order_id <= 0
)
{

    die(
        'Invalid Order ID.'
    );

}


if (
    $gold_weight < 0
    ||
    $hm < 0
    ||
    $gold_rate < 0
)
{

    die(
        'Invalid input values.'
    );

}


/* =====================================================
   WORKER WASTAGE
   gold_weight × 2.5%
===================================================== */

$worker_wastage =
    $gold_weight * 0.025;


/* =====================================================
   REMAINING GOLD
   gold_weight - hm
===================================================== */

$remaining_gold =
    $gold_weight - $hm;


/* =====================================================
   ESTIMATED PROFIT 1
   y × 4%
===================================================== */

$estimated_profit1 =
    $remaining_gold * 0.04;


/* =====================================================
   ESTIMATED PROFIT 2
   estimated_profit1 - worker_wastage
===================================================== */

$estimated_profit2 =
    $estimated_profit1
    -
    $worker_wastage;


/* =====================================================
   ADDITIONAL LOSS
   y × 10%

   Only if gold returned after
   3 months.
===================================================== */

$additional_loss = 0;


if (
    $returned_after_3_months
)
{

    $additional_loss =
        $remaining_gold * 0.10;

}


/* =====================================================
   LOSS OCCURED
   additional_loss × 4%

   Only if wastage <= 10%.
===================================================== */

$loss_occured = 0;


if (

    $returned_after_3_months

    &&

    $worker_wastage
    <=
    ($gold_weight * 0.10)

)
{

    $loss_occured =
        $additional_loss * 0.04;

}


/* =====================================================
   CURRENT PROFIT
===================================================== */

$current_profit =
    $estimated_profit2
    -
    $loss_occured;


/* =====================================================
   PROFIT BEFORE TAX
   gold_rate × current_profit
===================================================== */

$profit_before_tax =
    $gold_rate
    *
    $current_profit;


/* =====================================================
   TAX
   profit_before_tax × 0.18%
===================================================== */

$tax =
    $profit_before_tax
    *
    0.0018;


/* =====================================================
   PROFIT AFTER TAX
===================================================== */

$profit_after_tax =
    $profit_before_tax
    -
    $tax;


/* =====================================================
   PROFIT IN GOLD
===================================================== */

$profit_in_gold = 0;


if (
    $profit_before_tax != 0
)
{

    $profit_in_gold =

        (
            $profit_after_tax
            /
            $profit_before_tax
        )
        *
        $current_profit;

}


/* =====================================================
   SAVE
===================================================== */

$sql = "

    INSERT INTO profit_loss

    (

        order_id,

        item_name,

        gold_weight,

        worker_wastage,

        hm,

        remaining_gold,

        estimated_profit1,

        estimated_profit2,

        additional_loss,

        loss_occured,

        current_profit,

        gold_rate,

        profit_before_tax,

        tax,

        profit_after_tax,

        profit_in_gold

    )

    VALUES

    (

        '$order_id',

        '" .
        mysqli_real_escape_string(
            $conn,
            $item_name
        )
        . "',

        '$gold_weight',

        '$worker_wastage',

        '$hm',

        '$remaining_gold',

        '$estimated_profit1',

        '$estimated_profit2',

        '$additional_loss',

        '$loss_occured',

        '$current_profit',

        '$gold_rate',

        '$profit_before_tax',

        '$tax',

        '$profit_after_tax',

        '$profit_in_gold'

    )

    ON DUPLICATE KEY UPDATE

        item_name =
            VALUES(item_name),

        gold_weight =
            VALUES(gold_weight),

        worker_wastage =
            VALUES(worker_wastage),

        hm =
            VALUES(hm),

        remaining_gold =
            VALUES(remaining_gold),

        estimated_profit1 =
            VALUES(estimated_profit1),

        estimated_profit2 =
            VALUES(estimated_profit2),

        additional_loss =
            VALUES(additional_loss),

        loss_occured =
            VALUES(loss_occured),

        current_profit =
            VALUES(current_profit),

        gold_rate =
            VALUES(gold_rate),

        profit_before_tax =
            VALUES(profit_before_tax),

        tax =
            VALUES(tax),

        profit_after_tax =
            VALUES(profit_after_tax),

        profit_in_gold =
            VALUES(profit_in_gold)

";


if (
    mysqli_query(
        $conn,
        $sql
    )
)
{

    echo '

    <script>

        alert(
            "Profit & Loss saved successfully!"
        );

        window.location =
            "profit_loss.php";

    </script>

    ';

}
else
{

    echo '

    <script>

        alert('
        .
        json_encode(
            'Profit & Loss Error: '
            .
            mysqli_error($conn)
        )
        .
        ');

        window.location =
            "profit_loss.php";

    </script>

    ';

}

?>