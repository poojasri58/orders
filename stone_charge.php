<?php

require_once __DIR__ . '/auth_guard.php';
include 'db.php';


/* =========================================================
   FETCH STONE CHARGES
========================================================= */

$sql = "

    SELECT

        sc.stone_charge_id,
        sc.order_id,
        sc.item_id,
        sc.item_name,

        sc.re_weight,
        sc.crystal_weight,
        sc.pearl_weight,
        sc.enamel_weight,
        sc.cz_weight,

        sc.total_stone_charge,

        o.client_name,
        o.branch,
        o.item_code,
        o.quantity

    FROM stone_charges sc

    LEFT JOIN orders o
        ON sc.order_id = o.order_id

    ORDER BY
        sc.stone_charge_id DESC

";


$result = mysqli_query(
    $conn,
    $sql
);


if (!$result) {

    die(
        "Stone Charge Query Error: "
        . mysqli_error($conn)
    );

}


/* =========================================================
   FETCH ITEMS
========================================================= */

$itemSql = "

    SELECT

        oi.item_id,
        oi.order_id,
        oi.item_name,

        oi.re_weight,
        oi.crystal_weight,
        oi.pearl_weight,
        oi.enamel_weight,
        oi.cz_weight,

        o.client_name,
        o.branch,
        o.item_code,
        o.quantity

    FROM order_items oi

    LEFT JOIN orders o
        ON oi.order_id = o.order_id

    ORDER BY
        oi.item_id DESC

";


$itemResult = mysqli_query(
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
BVR Brothers - Stone Charge
</title>


<!-- =====================================================
     BOOTSTRAP
===================================================== -->

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">


<!-- =====================================================
     BOOTSTRAP ICONS
===================================================== -->

<link
rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


<!-- =====================================================
     EXISTING BVR THEME
===================================================== -->

<link
rel="stylesheet"
href="jewelry-theme.css">


<style>

/* =========================================================
   MAIN
========================================================= */

.main-container {

    padding: 34px;

    min-height: 100vh;

}


.container-box {

    background: rgba(255,255,255,.96);

    padding: 28px;

    border-radius: 18px;

    border: 1px solid
        rgba(217,164,65,.25);

    box-shadow:
        0 14px 40px
        rgba(2,43,36,.10);

}


/* =========================================================
   PAGE HEADER
========================================================= */

.page-header {

    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-bottom: 25px;

    padding-bottom: 20px;

    border-bottom:
        1px solid var(--line);

}


.page-title {

    margin: 0;

    color: var(--emerald);

    font-family:
        'Playfair Display',
        Georgia,
        serif;

    font-size: 30px;

    font-weight: 600;

}


.page-title i {

    color: var(--gold);

    margin-right: 8px;

}


/* =========================================================
   ADD BUTTON
========================================================= */

.add-button {

    background:
        linear-gradient(
            135deg,
            var(--gold-soft),
            var(--gold)
        );

    color: var(--emerald-dark);

    border:
        1px solid var(--gold-dark);

    padding:
        11px 20px;

    border-radius: 9px;

    cursor: pointer;

    font-size: 14px;

    font-weight: 700;

}


.add-button:hover {

    background:
        var(--emerald);

    color: white;

    border-color:
        var(--emerald);

}


/* =========================================================
   SEARCH
========================================================= */

.search-box {

    margin-bottom: 22px;

    max-width: 520px;

}


.search-box input {

    height: 44px;

    padding-left: 15px;

}


/* =========================================================
   TABLE
========================================================= */

.table-container {

    overflow-x: auto;

    border:
        1px solid var(--line);

    border-radius: 12px;

    background: white;

}


table {

    width: 100%;

    min-width: 1450px;

    border-collapse:
        separate;

    border-spacing: 0;

    margin-bottom: 0 !important;

}


th {

    background:
        var(--emerald) !important;

    color: white !important;

    text-align: center;

    white-space: nowrap;

    font-size: 12px;

    padding:
        13px 11px !important;

}


td {

    text-align: center;

    white-space: nowrap;

    vertical-align: middle;

    font-size: 13px;

    padding:
        11px !important;

}


tbody tr:nth-child(even) {

    background:
        #fbfaf5;

}


tbody tr:hover {

    background:
        #f5efdf !important;

}


.total-charge {

    color:
        var(--emerald);

    font-weight:
        700;

}


/* =========================================================
   MODAL
========================================================= */

#addStoneChargeModal
.modal-dialog {

    width: 95%;

    max-width: 1050px;

    margin:
        15px auto;

}


#addStoneChargeModal
.modal-content {

    border:
        1px solid
        rgba(217,164,65,.35);

    border-radius: 15px;

    overflow: hidden;

    box-shadow:
        0 25px 70px
        rgba(2,43,36,.25);

}


#addStoneChargeModal
.modal-header {

    background:
        linear-gradient(
            135deg,
            var(--emerald-dark),
            var(--emerald)
        );

    color: white;

    padding:
        17px 20px;

    border: none;

}


#addStoneChargeModal
.modal-title {

    font-family:
        'Playfair Display',
        Georgia,
        serif;

    font-size: 20px;

    font-weight: 600;

}


#addStoneChargeModal
.modal-title i {

    color:
        var(--gold-soft);

    margin-right: 7px;

}


#addStoneChargeModal
.modal-header
.btn-close {

    filter:
        invert(1);

}


#addStoneChargeModal
.modal-body {

    max-height:
        calc(100vh - 180px);

    overflow-y: auto;

    padding: 22px;

    background:
        var(--ivory);

}


/* =========================================================
   SECTION TITLES
========================================================= */

.section-title {

    color:
        var(--emerald);

    font-family:
        'Playfair Display',
        Georgia,
        serif;

    font-size: 16px;

    font-weight: 600;

    margin-top: 5px;

    margin-bottom: 14px;

    padding-bottom: 8px;

    border-bottom:
        1px solid var(--gold);

}


.section-title::before {

    content: "✦";

    color:
        var(--gold);

    margin-right: 7px;

}


/* =========================================================
   INFORMATION BOXES
========================================================= */

.order-info,
.stone-information,
.calculation-box {

    background:
        #fffdf8;

    padding:
        17px;

    border-radius:
        10px;

    border:
        1px solid var(--line);

    box-shadow:
        0 4px 14px
        rgba(2,43,36,.04);

}


.order-info {

    margin-bottom:
        22px;

}


.stone-information {

    margin-bottom:
        22px;

}


.form-label {

    font-size:
        12px;

    font-weight:
        700;

    color:
        var(--emerald);

    margin-bottom:
        6px;

}


.form-control,
.form-select {

    height:
        39px;

    font-size:
        13px;

}


.readonly {

    background:
        #eeeade !important;

    color:
        #68736f !important;

}


/* =========================================================
   CALCULATION
========================================================= */

.calculation-box {

    margin-bottom:
        20px;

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

    border-color:
        #d9c99e !important;

}


/* =========================================================
   MODAL FOOTER
========================================================= */

#addStoneChargeModal
.modal-footer {

    background:
        #fbfaf5;

    border-top:
        1px solid var(--line);

    padding:
        13px 20px;

}


#addStoneChargeModal
.btn-success {

    background:
        var(--emerald);

    border-color:
        var(--emerald);

    font-weight:
        700;

}


#addStoneChargeModal
.btn-success:hover {

    background:
        var(--gold);

    border-color:
        var(--gold);

    color:
        var(--emerald-dark);

}


</style>

</head>


<body>


<div class="main-container">


<div class="container-box">


<!-- =====================================================
     HEADER
===================================================== -->

<div class="page-header">


<h1 class="page-title">

<i class="bi bi-gem"></i>

Stone Charge

</h1>


<div>


<a
href="<?php echo htmlspecialchars($dashboardUrl, ENT_QUOTES, 'UTF-8'); ?>"
class="btn btn-secondary me-2">

<i class="bi bi-grid"></i>

Dashboard

</a>


<button
type="button"
class="add-button"
data-bs-toggle="modal"
data-bs-target="#addStoneChargeModal">

<i class="bi bi-plus-circle"></i>

Add Stone Charge

</button>


</div>


</div>


<!-- =====================================================
     SEARCH
===================================================== -->

<div class="search-box">


<input
type="text"
id="searchInput"
class="form-control"
placeholder="Search Order ID, Client, Branch, Item Code or Item Name">


</div>


<!-- =====================================================
     TABLE
===================================================== -->

<div class="table-container">


<table
id="stoneChargeTable"
class="table table-bordered table-hover">


<thead>


<tr>

<th>S.No</th>

<th>Order ID</th>

<th>Client Name</th>

<th>Branch</th>

<th>Item Code</th>

<th>Quantity</th>

<th>Item Name</th>

<th>R+E</th>

<th>Crystal</th>

<th>Pearl</th>

<th>Enamel</th>

<th>CZ</th>

<th>Total Stone Charge</th>

<th>Action</th>

</tr>


</thead>


<tbody>


<?php


$count = 1;


while (
    $row =
    mysqli_fetch_assoc($result)
) {


?>


<tr>


<td>

<?= $count++; ?>

</td>


<td>

<?= htmlspecialchars(
    $row['order_id']
); ?>

</td>


<td>

<?= htmlspecialchars(
    $row['client_name'] ?? ''
); ?>

</td>


<td>

<?= htmlspecialchars(
    $row['branch'] ?? ''
); ?>

</td>


<td>

<?= htmlspecialchars(
    $row['item_code'] ?? ''
); ?>

</td>


<td>

<?= htmlspecialchars(
    $row['quantity'] ?? ''
); ?>

</td>


<td>

<?= htmlspecialchars(
    $row['item_name'] ?? ''
); ?>

</td>


<td>

<?= htmlspecialchars(
    $row['re_weight']
); ?>

</td>


<td>

<?= htmlspecialchars(
    $row['crystal_weight']
); ?>

</td>


<td>

<?= htmlspecialchars(
    $row['pearl_weight']
); ?>

</td>


<td>

<?= htmlspecialchars(
    $row['enamel_weight']
); ?>

</td>


<td>

<?= htmlspecialchars(
    $row['cz_weight']
); ?>

</td>


<td class="total-charge">

₹<?= number_format(
    (float)$row['total_stone_charge'],
    2
); ?>

</td>


<td>


<a
href="edit_stone_charge.php?id=<?= $row['stone_charge_id']; ?>"
class="btn btn-success btn-sm"
title="Edit">

<i class="bi bi-pencil"></i>

</a>


<a
href="delete_stone_charge.php?id=<?= $row['stone_charge_id']; ?>"
class="btn btn-danger btn-sm"
title="Delete"

onclick="
return confirm(
'Are you sure you want to delete this stone charge?'
);
">

<i class="bi bi-trash"></i>

</a>


</td>


</tr>


<?php

}

?>


</tbody>


</table>


</div>


</div>


</div>



<!-- =====================================================
     ADD STONE CHARGE MODAL
===================================================== -->

<div
class="modal fade"
id="addStoneChargeModal"
tabindex="-1"
aria-hidden="true">


<div
class="modal-dialog modal-xl modal-dialog-scrollable">


<div class="modal-content">


<form
action="save_stone_charge.php"
method="POST">


<!-- HEADER -->

<div class="modal-header">


<h5 class="modal-title">

<i class="bi bi-gem"></i>

Add Stone Charge

</h5>


<button
type="button"
class="btn-close"
data-bs-dismiss="modal">

</button>


</div>


<!-- BODY -->

<div class="modal-body">


<!-- =================================================
     ORDER INFORMATION
================================================= -->

<h6 class="section-title">

Order Information

</h6>


<div class="order-info">


<div class="row g-3">


<!-- ITEM -->

<div class="col-md-4">


<label class="form-label">

Item

</label>


<select
name="item_id"
id="item_id"
class="form-select"
required>


<option value="">

Select Item

</option>


<?php

foreach ($items as $item) {

?>


<option
value="<?= $item['item_id']; ?>">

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


<!-- ORDER ID -->

<div class="col-md-4">


<label class="form-label">

Order ID

</label>


<input
type="text"
id="order_id"
class="form-control readonly"
readonly
placeholder="Auto fetched">


</div>


<!-- ITEM NAME -->

<div class="col-md-4">


<label class="form-label">

Item Name

</label>


<input
type="text"
id="item_name"
class="form-control readonly"
readonly
placeholder="Auto fetched">


</div>


<!-- CLIENT -->

<div class="col-md-4">


<label class="form-label">

Client Name

</label>


<input
type="text"
id="client_name"
class="form-control readonly"
readonly
placeholder="Auto fetched">


</div>


<!-- BRANCH -->

<div class="col-md-4">


<label class="form-label">

Branch

</label>


<input
type="text"
id="branch"
class="form-control readonly"
readonly
placeholder="Auto fetched">


</div>


<!-- ITEM CODE -->

<div class="col-md-4">


<label class="form-label">

Item Code

</label>


<input
type="text"
id="item_code"
class="form-control readonly"
readonly
placeholder="Auto fetched">


</div>


<!-- QUANTITY -->

<div class="col-md-4">


<label class="form-label">

Quantity

</label>


<input
type="text"
id="quantity"
class="form-control readonly"
readonly
placeholder="Auto fetched">


</div>


</div>


</div>


<!-- =================================================
     STONE INFORMATION
================================================= -->

<h6 class="section-title">

Stone / Material Details

</h6>


<div class="stone-information">


<div class="row g-3">


<!-- R+E -->

<div class="col-md">


<label class="form-label">

R+E

</label>


<input
type="number"
step="0.001"
id="re_weight"
name="re_weight"
class="form-control readonly"
readonly
value="0">


</div>


<!-- CRYSTAL -->

<div class="col-md">


<label class="form-label">

Crystal

</label>


<input
type="number"
step="0.001"
id="crystal_weight"
name="crystal_weight"
class="form-control readonly"
readonly
value="0">


</div>


<!-- PEARL -->

<div class="col-md">


<label class="form-label">

Pearl

</label>


<input
type="number"
step="0.001"
id="pearl_weight"
name="pearl_weight"
class="form-control readonly"
readonly
value="0">


</div>


<!-- ENAMEL -->

<div class="col-md">


<label class="form-label">

Enamel

</label>


<input
type="number"
step="0.001"
id="enamel_weight"
name="enamel_weight"
class="form-control readonly"
readonly
value="0">


</div>


<!-- CZ -->

<div class="col-md">


<label class="form-label">

CZ

</label>


<input
type="number"
step="0.001"
id="cz_weight"
name="cz_weight"
class="form-control readonly"
readonly
value="0">


</div>


</div>


</div>


<!-- =================================================
     CALCULATION
================================================= -->

<h6 class="section-title">

Automatic Calculations

</h6>


<div class="calculation-box">


<div class="row g-3">


<div class="col-md">


<label class="form-label">

R+E Amount

</label>


<input
type="text"
id="re_amount"
class="form-control readonly"
readonly
value="0.00">


<small>

R+E × 275

</small>


</div>


<div class="col-md">


<label class="form-label">

Crystal Amount

</label>


<input
type="text"
id="crystal_amount"
class="form-control readonly"
readonly
value="0.00">


<small>

Crystal × 150

</small>


</div>


<div class="col-md">


<label class="form-label">

Pearl Amount

</label>


<input
type="text"
id="pearl_amount"
class="form-control readonly"
readonly
value="0.00">


<small>

Pearl × 500

</small>


</div>


<div class="col-md">


<label class="form-label">

Enamel Amount

</label>


<input
type="text"
id="enamel_amount"
class="form-control readonly"
readonly
value="0.00">


<small>

Enamel × 400

</small>


</div>


<div class="col-md">


<label class="form-label">

CZ Amount

</label>


<input
type="text"
id="cz_amount"
class="form-control readonly"
readonly
value="0.00">


<small>

CZ × 400

</small>


</div>


<div class="col-md-2">


<label class="form-label">

Total Stone Charge

</label>


<input
type="text"
id="total_stone_charge"
class="form-control readonly"
readonly
value="0.00">


</div>


</div>


</div>


</div>


<!-- FOOTER -->

<div class="modal-footer">


<button
type="submit"
class="btn btn-success">

<i class="bi bi-check-circle"></i>

Save Stone Charge

</button>


<button
type="button"
class="btn btn-secondary"
data-bs-dismiss="modal">

Cancel

</button>


</div>


</form>


</div>


</div>


</div>



<!-- =====================================================
     BOOTSTRAP JS
===================================================== -->

<script
src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>


<script>

/* =========================================================
   ITEMS FROM PHP
========================================================= */

const items =

<?= json_encode(
    $items,
    JSON_HEX_TAG |
    JSON_HEX_APOS |
    JSON_HEX_QUOT |
    JSON_HEX_AMP
); ?>;


/* =========================================================
   ITEM SELECT
========================================================= */

document
.getElementById("item_id")
.addEventListener(
    "change",
    function () {


        const itemId =
            this.value;


        const item =
            items.find(
                function (item) {

                    return String(
                        item.item_id
                    ) === String(
                        itemId
                    );

                }
            );


        if (!item) {

            clearFields();

            return;

        }


        /* ORDER */

        document
        .getElementById(
            "order_id"
        )
        .value =
            item.order_id;


        /* ITEM NAME */

        document
        .getElementById(
            "item_name"
        )
        .value =
            item.item_name;


        /* CLIENT */

        document
        .getElementById(
            "client_name"
        )
        .value =
            item.client_name || "";


        /* BRANCH */

        document
        .getElementById(
            "branch"
        )
        .value =
            item.branch || "";


        /* ITEM CODE */

        document
        .getElementById(
            "item_code"
        )
        .value =
            item.item_code || "";


        /* QUANTITY */

        document
        .getElementById(
            "quantity"
        )
        .value =
            item.quantity || "";


        /* STONE WEIGHTS */

        document
        .getElementById(
            "re_weight"
        )
        .value =
            item.re_weight || 0;


        document
        .getElementById(
            "crystal_weight"
        )
        .value =
            item.crystal_weight || 0;


        document
        .getElementById(
            "pearl_weight"
        )
        .value =
            item.pearl_weight || 0;


        document
        .getElementById(
            "enamel_weight"
        )
        .value =
            item.enamel_weight || 0;


        document
        .getElementById(
            "cz_weight"
        )
        .value =
            item.cz_weight || 0;


        calculateStoneCharge();

    }
);


/* =========================================================
   CALCULATE STONE CHARGE
========================================================= */

function calculateStoneCharge()
{


    const re =
        parseFloat(
            document
            .getElementById(
                "re_weight"
            )
            .value
        ) || 0;


    const crystal =
        parseFloat(
            document
            .getElementById(
                "crystal_weight"
            )
            .value
        ) || 0;


    const pearl =
        parseFloat(
            document
            .getElementById(
                "pearl_weight"
            )
            .value
        ) || 0;


    const enamel =
        parseFloat(
            document
            .getElementById(
                "enamel_weight"
            )
            .value
        ) || 0;


    const cz =
        parseFloat(
            document
            .getElementById(
                "cz_weight"
            )
            .value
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


    const total =

        reAmount +

        crystalAmount +

        pearlAmount +

        enamelAmount +

        czAmount;


    document
    .getElementById(
        "re_amount"
    )
    .value =
        reAmount.toFixed(2);


    document
    .getElementById(
        "crystal_amount"
    )
    .value =
        crystalAmount.toFixed(2);


    document
    .getElementById(
        "pearl_amount"
    )
    .value =
        pearlAmount.toFixed(2);


    document
    .getElementById(
        "enamel_amount"
    )
    .value =
        enamelAmount.toFixed(2);


    document
    .getElementById(
        "cz_amount"
    )
    .value =
        czAmount.toFixed(2);


    document
    .getElementById(
        "total_stone_charge"
    )
    .value =
        total.toFixed(2);

}


/* =========================================================
   CLEAR
========================================================= */

function clearFields()
{


    [
        "order_id",
        "item_name",
        "client_name",
        "branch",
        "item_code",
        "quantity"
    ]
    .forEach(
        function (id) {

            document
            .getElementById(id)
            .value = "";

        }
    );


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
            .value = 0;

        }
    );


    calculateStoneCharge();

}


/* =========================================================
   SEARCH
========================================================= */

document
.getElementById("searchInput")
.addEventListener(
    "keyup",
    function () {


        const search =
            this.value.toLowerCase();


        document
        .querySelectorAll(
            "#stoneChargeTable tbody tr"
        )
        .forEach(
            function (row) {


                if (
                    row.innerText
                    .toLowerCase()
                    .includes(search)
                ) {

                    row.style.display =
                        "";

                }
                else {

                    row.style.display =
                        "none";

                }

            }
        );

    }
);


/* =========================================================
   RESET MODAL
========================================================= */

document
.getElementById(
    "addStoneChargeModal"
)
.addEventListener(
    "hidden.bs.modal",
    function () {


        document
        .getElementById(
            "item_id"
        )
        .value = "";


        clearFields();

    }
);

</script>


</body>

</html>