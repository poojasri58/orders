<?php

require_once __DIR__ . '/auth_guard.php';
include 'db.php';


/* =========================================================
   CHECK ID
========================================================= */

if (
    !isset($_GET['id'])
) {

    header(
        "Location: hm_charge.php"
    );

    exit();

}


$hm_charge_id =
    intval(
        $_GET['id']
    );


if ($hm_charge_id <= 0) {

    header(
        "Location: hm_charge.php"
    );

    exit();

}


/* =========================================================
   FETCH HM CHARGE
========================================================= */

$sql = "

    SELECT *

    FROM hm_charges

    WHERE hm_charge_id =
        '$hm_charge_id'

    LIMIT 1

";


$result =
    mysqli_query(
        $conn,
        $sql
    );


if (!$result) {

    die(
        "HM Charge Query Error: "
        . mysqli_error($conn)
    );

}


if (
    mysqli_num_rows($result)
    == 0
) {

    die(
        "HM Charge not found."
    );

}


$row =
    mysqli_fetch_assoc(
        $result
    );


/* =========================================================
   FETCH ITEMS
========================================================= */

$itemSql = "

    SELECT

        oi.item_id,

        oi.order_id,

        oi.item_name,

        oi.no_pcs,

        o.client_name,

        o.branch,

        o.item_code,

        o.quantity

    FROM order_items oi

    LEFT JOIN orders o
        ON oi.order_id = o.order_id

    ORDER BY oi.item_id DESC

";


$itemResult =
    mysqli_query(
        $conn,
        $itemSql
    );


if (!$itemResult) {

    die(
        "Item Query Error: "
        . mysqli_error($conn)
    );

}


$items = [];


while (
    $item =
    mysqli_fetch_assoc($itemResult)
) {

    $items[] = $item;

}

?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">


<title>

Edit HM Charge

</title>


<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">


<link
rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


<style>

:root {

    --emerald: #063c32;

    --emerald-dark: #022b24;

    --gold: #d9a441;

    --gold-light: #e8c978;

    --ivory: #faf7ef;

    --border: #ded8ca;

}


body {

    margin: 0;

    min-height: 100vh;

    padding: 30px;

    background:

        radial-gradient(
            circle at 10% 0%,
            rgba(217,164,65,.08),
            transparent 28%
        ),

        linear-gradient(
            135deg,
            #f8f5ed 0%,
            #f1ede2 100%
        );

}


.container-box {

    max-width:
        1050px;

    margin:
        auto;

    background:
        white;

    padding:
        30px;

    border-radius:
        18px;

    border:
        1px solid
        rgba(217,164,65,.25);

    box-shadow:
        0 14px 40px
        rgba(2,43,36,.10);

}


h3 {

    color:
        var(--emerald);

    font-family:
        Georgia,
        "Times New Roman",
        serif;

    margin-bottom:
        25px;

}


.section-title {

    color:
        var(--emerald);

    font-family:
        Georgia,
        "Times New Roman",
        serif;

    font-size:
        16px;

    font-weight:
        600;

    margin:
        20px 0 14px;

    padding-bottom:
        8px;

    border-bottom:
        1px solid
        var(--gold);

}


.section-title::before {

    content:
        "✦";

    color:
        var(--gold);

    margin-right:
        7px;

}


.info-box,
.calculation-box {

    background:
        #fffdf8;

    padding:
        17px;

    border-radius:
        10px;

    border:
        1px solid
        var(--border);

}


.form-label {

    font-size:
        12px;

    font-weight:
        700;

    color:
        var(--emerald);

}


.readonly {

    background:
        #eeeade !important;

}


.calculation-box
.form-control {

    background:
        #f1ecde !important;

    text-align:
        center;

    font-weight:
        700;

    color:
        var(--emerald);

}

</style>

</head>


<body>


<div class="container-box">


<h3>

<i
class="bi bi-cash-stack"
style="color:var(--gold);">
</i>

Edit HM Charge

</h3>


<form
action="update_hm_charge.php"
method="POST">


<input
type="hidden"
name="hm_charge_id"
value="<?= htmlspecialchars(
    $row['hm_charge_id']
); ?>">


<!-- =====================================================
     ORDER INFORMATION
===================================================== -->

<h6 class="section-title">

Order Information

</h6>


<div class="info-box">


<div class="row g-3">


<div class="col-md-4">


<label class="form-label">

Item

</label>


<select
name="item_id"
id="item_id"
class="form-select"
required>


<?php

foreach ($items as $item) {

?>


<option

value="<?= $item['item_id']; ?>"

<?=

$item['item_id']
==
$row['item_id']

?

'selected'

:

''

?>

>

Order #

<?= htmlspecialchars(
    $item['order_id']
); ?>

-

<?= htmlspecialchars(
    $item['item_name']
); ?>


</option>


<?php

}

?>


</select>


</div>


<div class="col-md-4">


<label class="form-label">

Order ID

</label>


<input
type="text"
id="order_id"
class="form-control readonly"
readonly
value="<?= htmlspecialchars(
    $row['order_id']
); ?>">


</div>


<div class="col-md-4">


<label class="form-label">

Item Name

</label>


<input
type="text"
id="item_name"
class="form-control readonly"
readonly
value="<?= htmlspecialchars(
    $row['item_name']
); ?>">


</div>


<div class="col-md-4">


<label class="form-label">

Client Name

</label>


<input
type="text"
id="client_name"
class="form-control readonly"
readonly>


</div>


<div class="col-md-4">


<label class="form-label">

Branch

</label>


<input
type="text"
id="branch"
class="form-control readonly"
readonly>


</div>


<div class="col-md-4">


<label class="form-label">

Item Code

</label>


<input
type="text"
id="item_code"
class="form-control readonly"
readonly>


</div>


</div>


</div>


<!-- =====================================================
     HM DETAILS
===================================================== -->

<h6 class="section-title">

HM Charge Details

</h6>


<div class="info-box">


<div class="row g-3">


<div class="col-md-4">


<label class="form-label">

Rate

</label>


<input
type="number"
step="0.01"
min="0"
name="rate"
id="rate"
class="form-control"
value="<?= htmlspecialchars(
    $row['rate']
); ?>"
required>


</div>


<div class="col-md-4">


<label class="form-label">

No. of Pieces

</label>


<input
type="number"
id="no_pcs"
class="form-control readonly"
readonly
value="<?= htmlspecialchars(
    $row['no_pcs']
); ?>">


</div>


<div class="col-md-4">


<label class="form-label">

Cost

</label>


<input
type="text"
id="cost"
class="form-control readonly"
readonly>


</div>


</div>


</div>


<!-- =====================================================
     CALCULATION
===================================================== -->

<h6 class="section-title">

Automatic Calculation

</h6>


<div class="calculation-box">


<div class="row g-3">


<div class="col-md-4">


<label class="form-label">

Rate

</label>


<input
type="text"
id="rate_display"
class="form-control readonly"
readonly>


</div>


<div class="col-md-4">


<label class="form-label">

No. of Pieces

</label>


<input
type="text"
id="pieces_display"
class="form-control readonly"
readonly>


</div>


<div class="col-md-4">


<label class="form-label">

Total HM Cost

</label>


<input
type="text"
id="total_cost"
class="form-control readonly"
readonly>


</div>


</div>


<div class="mt-3">

<small>

Cost = Rate × No. of Pieces

</small>

</div>


</div>


<!-- BUTTONS -->

<div class="mt-4">


<button
type="submit"
class="btn btn-success">

<i class="bi bi-check-circle"></i>

Update HM Charge

</button>


<a
href="hm_charge.php"
class="btn btn-secondary ms-2">

Cancel

</a>


</div>


</form>


</div>


<script>

/* =========================================================
   ITEMS
========================================================= */

const items =

<?= json_encode(
    $items,
    JSON_HEX_TAG |
    JSON_HEX_APOS |
    JSON_HEX_QUOT |
    JSON_HEX_AMP
); ?>;


const itemSelector =
document.getElementById(
    "item_id"
);


/* =========================================================
   LOAD ITEM
========================================================= */

function loadItem()
{


    const item =
        items.find(
            function (item) {

                return String(
                    item.item_id
                ) === String(
                    itemSelector.value
                );

            }
        );


    if (!item) {

        return;

    }


    document
    .getElementById(
        "order_id"
    )
    .value =
        item.order_id;


    document
    .getElementById(
        "item_name"
    )
    .value =
        item.item_name;


    document
    .getElementById(
        "client_name"
    )
    .value =
        item.client_name || "";


    document
    .getElementById(
        "branch"
    )
    .value =
        item.branch || "";


    document
    .getElementById(
        "item_code"
    )
    .value =
        item.item_code || "";


    document
    .getElementById(
        "no_pcs"
    )
    .value =
        item.no_pcs || 0;


    calculateHMCharge();

}


/* =========================================================
   CALCULATE
========================================================= */

function calculateHMCharge()
{


    const rate =
        parseFloat(
            document
            .getElementById(
                "rate"
            )
            .value
        ) || 0;


    const noPcs =
        parseInt(
            document
            .getElementById(
                "no_pcs"
            )
            .value
        ) || 0;


    const cost =
        rate * noPcs;


    document
    .getElementById(
        "cost"
    )
    .value =
        cost.toFixed(2);


    document
    .getElementById(
        "rate_display"
    )
    .value =
        rate.toFixed(2);


    document
    .getElementById(
        "pieces_display"
    )
    .value =
        noPcs;


    document
    .getElementById(
        "total_cost"
    )
    .value =
        cost.toFixed(2);

}


/* =========================================================
   EVENTS
========================================================= */

itemSelector.addEventListener(
    "change",
    loadItem
);


document
.getElementById(
    "rate"
)
.addEventListener(
    "input",
    calculateHMCharge
);


/* INITIAL */

loadItem();

</script>


</body>

</html>