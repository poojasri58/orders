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
        "Location: stone_charge.php"
    );

    exit();

}


$stone_charge_id =
    intval(
        $_GET['id']
    );


if ($stone_charge_id <= 0) {

    header(
        "Location: stone_charge.php"
    );

    exit();

}


/* =========================================================
   GET STONE CHARGE
========================================================= */

$sql = "

    SELECT *

    FROM stone_charges

    WHERE stone_charge_id =
        '$stone_charge_id'

    LIMIT 1

";


$result =
    mysqli_query(
        $conn,
        $sql
    );


if (!$result) {

    die(
        "Stone Charge Query Error: "
        . mysqli_error($conn)
    );

}


if (
    mysqli_num_rows($result)
    == 0
) {

    die(
        "Stone Charge not found."
    );

}


$row =
    mysqli_fetch_assoc(
        $result
    );


/* =========================================================
   GET ITEMS
========================================================= */

$itemSql = "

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

    ORDER BY item_id DESC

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
Edit Stone Charge
</title>


<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">


<link
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
rel="stylesheet">


<link
rel="stylesheet"
href="jewelry-theme.css">


<style>

body {

    padding:
        30px;

}


.container-box {

    max-width:
        1100px;

    margin:
        auto;

    background:
        white;

    padding:
        30px;

    border-radius:
        14px;

    border:
        1px solid var(--line);

    box-shadow:
        0 8px 24px
        rgba(6,60,50,.07);

}


h3 {

    color:
        var(--emerald);

    font-family:
        'Playfair Display',
        Georgia,
        serif;

    margin-bottom:
        25px;

}


.section-title {

    color:
        var(--emerald);

    font-family:
        'Playfair Display',
        Georgia,
        serif;

    font-size:
        16px;

    font-weight:
        600;

    margin-top:
        20px;

    margin-bottom:
        14px;

    padding-bottom:
        8px;

    border-bottom:
        1px solid var(--gold);

}


.section-title::before {

    content:
        "✦";

    color:
        var(--gold);

    margin-right:
        7px;

}


.info-box {

    background:
        #fffdf8;

    padding:
        17px;

    border-radius:
        10px;

    border:
        1px solid var(--line);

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


.calculation-box {

    background:
        #fffdf8;

    padding:
        17px;

    border-radius:
        10px;

    border:
        1px solid var(--line);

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
class="bi bi-gem"
style="color:var(--gold);">
</i>

Edit Stone Charge

</h3>


<form
action="update_stone_charge.php"
method="POST">


<input
type="hidden"
name="stone_charge_id"
value="<?= htmlspecialchars(
    $row['stone_charge_id']
); ?>">


<!-- =====================================================
     ITEM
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


</div>


</div>


<!-- =====================================================
     STONE WEIGHTS
===================================================== -->

<h6 class="section-title">

Stone / Material Details

</h6>


<div class="info-box">


<div class="row g-3">


<div class="col">


<label class="form-label">

R+E

</label>


<input
type="number"
step="0.001"
name="re_weight"
id="re_weight"
class="form-control"
value="<?= htmlspecialchars(
    $row['re_weight']
); ?>"
required>


</div>


<div class="col">


<label class="form-label">

Crystal

</label>


<input
type="number"
step="0.001"
name="crystal_weight"
id="crystal_weight"
class="form-control"
value="<?= htmlspecialchars(
    $row['crystal_weight']
); ?>"
required>


</div>


<div class="col">


<label class="form-label">

Pearl

</label>


<input
type="number"
step="0.001"
name="pearl_weight"
id="pearl_weight"
class="form-control"
value="<?= htmlspecialchars(
    $row['pearl_weight']
); ?>"
required>


</div>


<div class="col">


<label class="form-label">

Enamel

</label>


<input
type="number"
step="0.001"
name="enamel_weight"
id="enamel_weight"
class="form-control"
value="<?= htmlspecialchars(
    $row['enamel_weight']
); ?>"
required>


</div>


<div class="col">


<label class="form-label">

CZ

</label>


<input
type="number"
step="0.001"
name="cz_weight"
id="cz_weight"
class="form-control"
value="<?= htmlspecialchars(
    $row['cz_weight']
); ?>"
required>


</div>


</div>


</div>


<!-- =====================================================
     CALCULATION
===================================================== -->

<h6 class="section-title">

Automatic Calculations

</h6>


<div class="calculation-box">


<div class="row g-3">


<div class="col">

<label class="form-label">

R+E Amount

</label>

<input
type="text"
id="re_amount"
class="form-control readonly"
readonly>

</div>


<div class="col">

<label class="form-label">

Crystal Amount

</label>

<input
type="text"
id="crystal_amount"
class="form-control readonly"
readonly>

</div>


<div class="col">

<label class="form-label">

Pearl Amount

</label>

<input
type="text"
id="pearl_amount"
class="form-control readonly"
readonly>

</div>


<div class="col">

<label class="form-label">

Enamel Amount

</label>

<input
type="text"
id="enamel_amount"
class="form-control readonly"
readonly>

</div>


<div class="col">

<label class="form-label">

CZ Amount

</label>

<input
type="text"
id="cz_amount"
class="form-control readonly"
readonly>

</div>


<div class="col-md-2">

<label class="form-label">

Total Stone Charge

</label>

<input
type="text"
id="total_stone_charge"
class="form-control readonly"
readonly>

</div>


</div>


</div>


<!-- =====================================================
     BUTTONS
===================================================== -->

<div class="mt-4">


<button
type="submit"
class="btn btn-success">

<i class="bi bi-check-circle"></i>

Update Stone Charge

</button>


<a
href="stone_charge.php"
class="btn btn-secondary ms-2">

Cancel

</a>


</div>


</form>


</div>


<script>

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
   CALCULATE
========================================================= */

function calculateStoneCharge()
{

    const re =
        parseFloat(
            document.getElementById(
                "re_weight"
            ).value
        ) || 0;


    const crystal =
        parseFloat(
            document.getElementById(
                "crystal_weight"
            ).value
        ) || 0;


    const pearl =
        parseFloat(
            document.getElementById(
                "pearl_weight"
            ).value
        ) || 0;


    const enamel =
        parseFloat(
            document.getElementById(
                "enamel_weight"
            ).value
        ) || 0;


    const cz =
        parseFloat(
            document.getElementById(
                "cz_weight"
            ).value
        ) || 0;


    const reAmount =
        re * 275;


    const crystalAmount =
        crystal * 150;


    const pearlAmount =
        pearl * 500;


    const enamelAmount =
        enamel * 400;


    const czAmount =
        cz * 400;


    document.getElementById(
        "re_amount"
    ).value =
        reAmount.toFixed(2);


    document.getElementById(
        "crystal_amount"
    ).value =
        crystalAmount.toFixed(2);


    document.getElementById(
        "pearl_amount"
    ).value =
        pearlAmount.toFixed(2);


    document.getElementById(
        "enamel_amount"
    ).value =
        enamelAmount.toFixed(2);


    document.getElementById(
        "cz_amount"
    ).value =
        czAmount.toFixed(2);


    document.getElementById(
        "total_stone_charge"
    ).value =

        (
            reAmount +
            crystalAmount +
            pearlAmount +
            enamelAmount +
            czAmount
        ).toFixed(2);

}


/* =========================================================
   ITEM CHANGE
========================================================= */

itemSelector.addEventListener(
    "change",
    function ()
    {

        const item =
            items.find(
                function (x) {

                    return String(
                        x.item_id
                    ) === String(
                        itemSelector.value
                    );

                }
            );


        if (!item) {

            return;

        }


        document.getElementById(
            "order_id"
        ).value =
            item.order_id;


        document.getElementById(
            "item_name"
        ).value =
            item.item_name;


        document.getElementById(
            "re_weight"
        ).value =
            item.re_weight || 0;


        document.getElementById(
            "crystal_weight"
        ).value =
            item.crystal_weight || 0;


        document.getElementById(
            "pearl_weight"
        ).value =
            item.pearl_weight || 0;


        document.getElementById(
            "enamel_weight"
        ).value =
            item.enamel_weight || 0;


        document.getElementById(
            "cz_weight"
        ).value =
            item.cz_weight || 0;


        calculateStoneCharge();

    }
);


/* =========================================================
   INPUT EVENTS
========================================================= */

[
    "re_weight",
    "crystal_weight",
    "pearl_weight",
    "enamel_weight",
    "cz_weight"
]
.forEach(
    function (id) {

        document
        .getElementById(id)
        .addEventListener(
            "input",
            calculateStoneCharge
        );

    }
);


/* INITIAL */

calculateStoneCharge();

</script>


</body>

</html>